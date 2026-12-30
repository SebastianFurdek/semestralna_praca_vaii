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

    /*
     * TODO: Implementuj metodu assign_exercise ktora priradi jednotlive cviky k danemu treningu
     * TODO: Metoda by mala prijat pole poli kde vnutorne pole obsahuje id cviku, pocet serii, pocet opakovani a hmotnost
     * TODO: Metoda by mala ulozit tieto informacie do tabulky workout_exercise
     * TODO: Zisti ako sa posiela pole poli z formulara do PHP a ako sa tieto informacie ulozia do databazy
     * */
    public function assign_exercise(Request $request): Response {
        if(!$request->isPost()) {
            throw new HttpException(405);
        }
        $workout_exercise = new WorkoutExercise();
        $workout_exercise->setFromRequest($request, ['workout_id', 'exercise_id']);
        $workout_exercise->exercise_name = Exercise::getOne((int)$workout_exercise->exercise_id)?->name ?? '';
        $workout_exercise->workout_name = Exercise::getOne((int)$workout_exercise->workout_id)?->name ?? '';
        $workout_exercise->series = $request->post('series') ?? 0;
        $workout_exercise->repetitions = $request->post('repetitions') ?? 0;
        $workout_exercise->weight = $request->post('weight') ?? 0;
        $workout_exercise->save();

        return $this->redirect($this->url('workout.index'));
    }
}
