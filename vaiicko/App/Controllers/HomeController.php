<?php

namespace App\Controllers;

use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutExercise;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class HomeController
 * Handles actions related to the home page and other public actions.
 *
 * This controller includes actions that are accessible to all users, including a default landing page and a contact
 * page. It provides a mechanism for authorizing actions based on user permissions.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * The landing page and contact page are public; application data requires a logged-in user.
     *
     * @param string $action The action name to authorize.
     * @return bool Whether the requested action is available to the current user.
     */
    public function authorize(Request $request, string $action): bool
    {
        if (in_array($action, ['index', 'contact'], true)) {
            return true;
        }

        return $this->user->isLoggedIn();
    }

    /**
     * Displays the default home page.
     *
     * This action serves the main HTML view of the home page.
     *
     * @return Response The response object containing the rendered HTML for the home page.
     */
    public function index(Request $request): Response
    {
        return $this->html();
    }

    /**
     * Displays the workout recording page.
     *
     * @return Response The response object containing the rendered HTML for the workout page.
     */
    public function trainingPlans(Request $request): Response
    {
        return $this->html();
    }

    public function workouts(Request $request): Response
    {
        $workouts = Workout::getAll('user_id = ?', [$this->currentUserId()], 'created_at DESC');

        return $this->html([
            'workouts' => $workouts,
            'exerciseCounts' => $this->getWorkoutExerciseCounts($workouts),
            'exercises' => Exercise::getAll('user_id = ?', [$this->currentUserId()], 'name ASC'),
        ]);
    }

    public function saveWorkout(Request $request): Response
    {
        $this->requirePost($request);
        $workout = new Workout();
        $workout->setFromRequest($request, ['name']);
        $workout->userId = $this->currentUserId();
        $workout->save();
        $this->saveWorkoutExercises($workout, $request->post('exerciseIds'));

        return $this->redirect($this->url('home.workouts'));
    }

    public function editWorkout(Request $request): Response
    {
        $workout = $this->getOwnedWorkout($this->requestedId($request->get('id')));
        if ($workout === null) {
            return $this->redirect($this->url('home.workouts'));
        }

        $workouts = Workout::getAll('user_id = ?', [$this->currentUserId()], 'created_at DESC');
        return $this->html([
            'workout' => $workout,
            'selectedExerciseIds' => $this->getWorkoutExerciseIds($workout->id),
            'workouts' => $workouts,
            'exerciseCounts' => $this->getWorkoutExerciseCounts($workouts),
            'exercises' => Exercise::getAll('user_id = ?', [$this->currentUserId()], 'name ASC'),
        ], 'workouts');
    }

    public function updateWorkout(Request $request): Response
    {
        $this->requirePost($request);
        $workout = $this->getOwnedWorkout($this->requestedId($request->post('id')));
        if ($workout !== null) {
            $workout->setFromRequest($request, ['name']);
            $workout->save();
            foreach (WorkoutExercise::getAll('workout_id = ?', [$workout->id]) as $workoutExercise) {
                $workoutExercise->delete();
            }
            $this->saveWorkoutExercises($workout, $request->post('exerciseIds'));
        }

        return $this->redirect($this->url('home.workouts'));
    }

    public function deleteWorkout(Request $request): Response
    {
        $this->requirePost($request);
        $workout = $this->getOwnedWorkout($this->requestedId($request->post('id')));
        if ($workout !== null) {
            $workout->delete();
        }

        return $this->redirect($this->url('home.workouts'));
    }

    public function exercises(Request $request): Response
    {
        return $this->html(['exercises' => Exercise::getAll(
            'user_id = ?',
            [$this->currentUserId()],
            'created_at DESC'
        )]);
    }

    public function saveExercise(Request $request): Response
    {
        $this->requirePost($request);
        $exercise = new Exercise();
        $exercise->setFromRequest($request, ['name', 'description']);
        $exercise->userId = $this->currentUserId();
        $exercise->save();

        return $this->redirect($this->url('home.exercises'));
    }

    public function editExercise(Request $request): Response
    {
        $exercise = $this->getOwnedExercise($this->requestedId($request->get('id')));
        if ($exercise === null) {
            return $this->redirect($this->url('home.exercises'));
        }

        return $this->html([
            'exercise' => $exercise,
            'exercises' => Exercise::getAll(
                'user_id = ?',
                [$this->currentUserId()],
                'created_at DESC'
            ),
        ], 'exercises');
    }

    public function updateExercise(Request $request): Response
    {
        $this->requirePost($request);
        $exercise = $this->getOwnedExercise($this->requestedId($request->post('id')));
        if ($exercise !== null) {
            $exercise->setFromRequest($request, ['name', 'description']);
            $exercise->save();
        }

        return $this->redirect($this->url('home.exercises'));
    }

    public function deleteExercise(Request $request): Response
    {
        $this->requirePost($request);
        $exercise = $this->getOwnedExercise($this->requestedId($request->post('id')));
        if ($exercise !== null) {
            $exercise->delete();
        }

        return $this->redirect($this->url('home.exercises'));
    }

    private function getWorkoutExerciseIds(?int $workoutId): array
    {
        if ($workoutId === null) {
            return [];
        }

        return array_map(
            static fn(WorkoutExercise $item): int => $item->exerciseId,
            WorkoutExercise::getAll('workout_id = ?', [$workoutId])
        );
    }

    private function currentUserId(): int
    {
        return $this->user->getIdentity()->getId();
    }

    private function getOwnedWorkout(int $id): ?Workout
    {
        $workout = Workout::getOne($id);
        return $workout !== null && $workout->userId === $this->currentUserId() ? $workout : null;
    }

    private function getOwnedExercise(int $id): ?Exercise
    {
        $exercise = Exercise::getOne($id);
        return $exercise !== null && $exercise->userId === $this->currentUserId() ? $exercise : null;
    }

    private function requirePost(Request $request): void
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
    }

    private function requestedId(mixed $value): int
    {
        if (!is_string($value) && !is_int($value)) {
            return 0;
        }

        $id = filter_var($value, FILTER_VALIDATE_INT);
        return $id !== false && $id > 0 ? $id : 0;
    }

    private function getWorkoutExerciseCounts(array $workouts): array
    {
        $exerciseCounts = [];
        foreach ($workouts as $workout) {
            $exerciseCounts[$workout->id] = WorkoutExercise::getCount('workout_id = ?', [$workout->id]);
        }

        return $exerciseCounts;
    }

    private function saveWorkoutExercises(Workout $workout, mixed $exerciseIds): void
    {
        if (!is_array($exerciseIds)) {
            return;
        }

        $exerciseIds = array_unique(array_map(
            static function (mixed $id): int {
                if (!is_string($id) && !is_int($id)) {
                    return 0;
                }

                $parsedId = filter_var($id, FILTER_VALIDATE_INT);
                return $parsedId !== false && $parsedId > 0 ? $parsedId : 0;
            },
            $exerciseIds
        ));
        foreach ($exerciseIds as $exerciseId) {
            $exercise = $exerciseId > 0 ? Exercise::getOne($exerciseId) : null;
            if ($exercise === null || $exercise->userId !== $this->currentUserId()) {
                continue;
            }

            $workoutExercise = new WorkoutExercise();
            $workoutExercise->workoutId = (int)$workout->id;
            $workoutExercise->exerciseId = $exerciseId;
            $workoutExercise->save();
        }
    }
}
