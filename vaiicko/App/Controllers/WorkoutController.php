<?php

namespace App\Controllers;

use App\Models\Workout;
use App\Models\WorkoutExercise;
use App\Models\Exercise;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class WorkoutController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $action === 'index' || $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        $workouts = $this->user->isLoggedIn()
            ? Workout::getAll('user_id = ?', [(int)$this->user->getId()], 'name')
            : [];
        $exercises = $this->user->isLoggedIn()
            ? Exercise::getAll('user_id = ?', [(int)$this->user->getId()], 'name')
            : [];
        $workoutExercises = $this->user->isLoggedIn()
            ? WorkoutExercise::getAll(
                'workout_id IN (SELECT id FROM workout WHERE user_id = ?)',
                [(int)$this->user->getId()]
            )
            : [];

        return $this->html([
            'workouts' => $workouts,
            'exercises' => $exercises,
            'workoutExercises' => $workoutExercises,
        ]);
    }

    public function create_workout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        [$name, $description] = $this->validateWorkoutInput($request);
        $workout = new Workout();
        $workout->setFromRequest($request, ['name', 'description']);
        $workout->name = $name;
        $workout->description = $description;
        $workout->userId = (int)$this->user->getId();
        $workout->save();

        return $this->redirect($this->url('workout.index'));
    }

    public function edit_workout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $workout = $this->getOwnedWorkout($request->post('id'));
        [$name, $description] = $this->validateWorkoutInput($request);
        $workout->name = $name;
        $workout->description = $description;
        $workout->save();

        return $this->redirect($this->url('workout.index'));
    }

    public function delete_workout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $workout = $this->getOwnedWorkout($request->post('id'));
        $workout->delete();

        return $this->redirect($this->url('workout.index'));
    }

    private function getOwnedWorkout(mixed $id): Workout
    {
        if (!is_string($id) || !ctype_digit($id) || (int)$id < 1) {
            throw new HttpException(400, 'Neplatné ID tréningu.');
        }

        $workout = Workout::getOne((int)$id);
        if ($workout === null || $workout->userId !== (int)$this->user->getId()) {
            throw new HttpException(404, 'Tréning neexistuje alebo ho nemáte oprávnenie upraviť.');
        }

        return $workout;
    }

    /**
     * @return array{string, string}
     */
    private function validateWorkoutInput(Request $request): array
    {
        $name = $request->post('name');
        $description = $request->post('description') ?? '';
        if (!is_string($name) || !is_string($description)) {
            throw new HttpException(400, 'Zadajte platný názov a popis tréningu.');
        }

        $name = trim($name);
        $description = trim($description);
        $nameLength = preg_match_all('/./us', $name);
        $descriptionLength = preg_match_all('/./us', $description);

        if ($name === '') {
            throw new HttpException(400, 'Názov tréningu je povinný.');
        }
        if ($nameLength === false || $descriptionLength === false) {
            throw new HttpException(400, 'Názov alebo popis obsahuje neplatný text.');
        }
        if ($nameLength > 100 || $descriptionLength > 500) {
            throw new HttpException(400, 'Názov môže mať najviac 100 a popis 500 znakov.');
        }

        return [$name, $description];
    }


    public function get_all_exercises(Request $request): Response
    {
        $exercises = $this->user->isLoggedIn()
            ? Exercise::getAll('user_id = ?', [(int)$this->user->getId()], 'name')
            : [];

        return $this->html(['exercises' => $exercises]);

    }

    public function assign_exercise(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        //najskor skontroluj ci workout patri uzivatelovi a ci cviky patri uzivatelovi
        $workout_id = $request->post('workout_id');
        $this->getOwnedWorkout($workout_id);

        $this->sync_workout_exercises_v2($this->validate_owned_exercises($this->validate_exercises($request)), (int)$workout_id);

        return $this->redirect($this->url('workout.index'));
    }

    private function validate_exercises(Request $request): array
    {
        // Ak nebol odoslaný žiadny cvik, použijeme prázdne pole.
        $exercisesData = $request->post('exercises') ?? [];

        // Kontrolujeme iba to, či ide o pole.
        if (!is_array($exercisesData)) {
            throw new HttpException(400, 'Neplatné údaje o cvičeniach.');
        }

        foreach ($exercisesData as $exerciseData) {

            if (!is_array($exerciseData)) {
                throw new HttpException(400, 'Neplatné údaje o cvičení.');
            }

            if (!isset(
                $exerciseData['exercise_id'],
                $exerciseData['series'],
                $exerciseData['repetitions'],
                $exerciseData['weight']
            )) {
                throw new HttpException(400, 'Chýbajú povinné údaje o cvičení.');
            }

            if (
                !is_numeric($exerciseData['exercise_id']) ||
                !is_numeric($exerciseData['series']) ||
                !is_numeric($exerciseData['repetitions']) ||
                !is_numeric($exerciseData['weight'])
            ) {
                throw new HttpException(400, 'Neplatné hodnoty cvičenia.');
            }

            if (
                (int)$exerciseData['exercise_id'] < 1 ||
                (int)$exerciseData['series'] < 1 ||
                (int)$exerciseData['repetitions'] < 1 ||
                (float)$exerciseData['weight'] < 0
            ) {
                throw new HttpException(400, 'Hodnoty cvičenia sú mimo povoleného rozsahu.');
            }
        }

        return $exercisesData;
    }

    private function validate_owned_exercises(array $exercisesData): array
    {
        foreach ($exercisesData as $exerciseData) {
            $exercise = Exercise::getOne((int)$exerciseData['exercise_id']);
            if ($exercise === null || $exercise->userId !== (int)$this->user->getId()) {
                throw new HttpException(404, 'Cvičenie neexistuje alebo ho nemáte oprávnenie priradiť.');
            }
        }

        return $exercisesData;
    }


    /*
     * TODO: Implement a method to synchronize the exercises assigned to a workout. This method should handle adding new exercises, updating existing ones, and removing any exercises that are no longer assigned to the workout. It should ensure that the data integrity is maintained and that only valid exercises are associated with the workout.
     */
    private function sync_workout_exercises(array $exercisesData, int $workout_id): void
    {
        foreach ($exercisesData as $exerciseData) {
            //ak cvicenie uz existuje len ho aktualizuj
            $existing_exercise = WorkoutExercise::getAll(
                'exercise_id = ? AND workout_id = ?',
                [$exerciseData['exercise_id'], $workout_id],
                null,
                1
            )[0] ?? null;
            if ($existing_exercise === null) {
                $newExercise = new WorkoutExercise();
                $newExercise->workoutId = $workout_id;
                $newExercise->exerciseId = $exerciseData['exercise_id'];
                $newExercise->series = $exerciseData['series'];
                $newExercise->repetitions = $exerciseData['repetitions'];
                $newExercise->weight = $exerciseData['weight'];
                $newExercise->workout_name = WorkoutExercise::executeRawSQL(
                    'SELECT name FROM workout WHERE id = ?',
                    [$workout_id]
                )[0]['name'] ?? '';
                $newExercise->exercise_name = WorkoutExercise::executeRawSQL(
                    'SELECT name FROM exercise WHERE id = ?',
                    [$exerciseData['exercise_id']]
                )[0]['name'] ?? '';
                $newExercise->save();
            } else {
                $existing_exercise->series = $exerciseData['series'];
                $existing_exercise->repetitions = $exerciseData['repetitions'];
                $existing_exercise->weight = $exerciseData['weight'];
                $existing_exercise->save();
            }
        }
    }

    private function sync_workout_exercises_v2(array $exercisesData, int $workout_id): void
    {
        /*
         * Ak cvičenie už existuje, aktualizuj jeho údaje. Ak neexistuje, vytvor nové cvičenie. Ak existujú cvičenia, ktoré nie sú v zozname, odstráň ich.
         * Tento prístup zabezpečí, že zoznam cvičení priradených k tréningu bude vždy aktuálny a zodpovedá tomu, čo používateľ zadal
         */
        $allExistingExercises = WorkoutExercise::getAll(
            'workout_id = ?',
            [$workout_id]
        );

        //postupne prechadzame všetky cvičenia, ktoré boli odoslané z formulára
        if ($allExistingExercises === null) {
            //INSERT
            foreach ($exercisesData as $exerciseData) {
                //niesu zaradene ziadne cvicenia tak vytvor nove cvicenia
                $newExercise = new WorkoutExercise();
                $newExercise->workoutId = $workout_id;
                $newExercise->exerciseId = $exerciseData['exercise_id'];
                $newExercise->series = $exerciseData['series'];
                $newExercise->repetitions = $exerciseData['repetitions'];
                $newExercise->weight = $exerciseData['weight'];
                $newExercise->workout_name = WorkoutExercise::executeRawSQL(
                    'SELECT name FROM workout WHERE id = ?',
                    [$workout_id]
                )[0]['name'] ?? '';
                $newExercise->exercise_name = WorkoutExercise::executeRawSQL(
                    'SELECT name FROM exercise WHERE id = ?',
                    [$exerciseData['exercise_id']]
                )[0]['name'] ?? '';
                $newExercise->save();
            }
        } elseif ($allExistingExercises !== null) {
            //ak sa cvicenia nachadzaju v databaze aj vo formulari tak ich len aktualizuj
            foreach ($exercisesData as $exerciseData) {
                $existing_exercise = WorkoutExercise::getAll(
                    'exercise_id = ? AND workout_id = ?',
                    [$exerciseData['exercise_id'], $workout_id],
                    null,
                    1
                )[0] ?? null;

                if ($existing_exercise !== null) {
                    //UPDATE
                    $existing_exercise->series = $exerciseData['series'];
                    $existing_exercise->repetitions = $exerciseData['repetitions'];
                    $existing_exercise->weight = $exerciseData['weight'];
                    $existing_exercise->save();
                } else {
                    //INSERT
                    $newExercise = new WorkoutExercise();
                    $newExercise->workoutId = $workout_id;
                    $newExercise->exerciseId = $exerciseData['exercise_id'];
                    $newExercise->series = $exerciseData['series'];
                    $newExercise->repetitions = $exerciseData['repetitions'];
                    $newExercise->weight = $exerciseData['weight'];
                    $newExercise->workout_name = WorkoutExercise::executeRawSQL(
                        'SELECT name FROM workout WHERE id = ?',
                        [$workout_id]
                    )[0]['name'] ?? '';
                    $newExercise->exercise_name = WorkoutExercise::executeRawSQL(
                        'SELECT name FROM exercise WHERE id = ?',
                        [$exerciseData['exercise_id']]
                    )[0]['name'] ?? '';
                    $newExercise->save();
                }
            }

            //ak sa cvicenia nachadzaju v databaze ale nie vo formulari tak ich odstran
            foreach ($allExistingExercises as $existingExercise) {
                $found = false;
                foreach ($exercisesData as $exerciseData) {
                    if ($existingExercise->exerciseId === (int)$exerciseData['exercise_id']) {
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $existingExercise->delete();
                }
            }

        }
    }
}

