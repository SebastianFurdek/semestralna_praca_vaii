<?php

namespace App\Controllers;

use App\Models\Exercise;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ExerciseController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $action === 'index' || $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        $exercises = $this->user->isLoggedIn()
            ? Exercise::getAll('user_id = ?', [(int)$this->user->getId()], 'name')
            : [];

        return $this->html(compact('exercises'));
    }

    public function create_exercise(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $name = $request->post('name');
        $description = $request->post('description');
        if ($description === null) {
            $description = '';
        }

        if (!is_string($name) || !is_string($description)) {
            throw new HttpException(400, 'Zadajte platný názov a popis cviku.');
        }

        $name = trim($name);
        $description = trim($description);
        $nameLength = preg_match_all('/./us', $name);
        $descriptionLength = preg_match_all('/./us', $description);

        if ($name === '') {
            throw new HttpException(400, 'Názov cviku je povinný.');
        }
        if ($nameLength === false || $descriptionLength === false) {
            throw new HttpException(400, 'Názov alebo popis obsahuje neplatný text.');
        }
        if ($nameLength > 50 || $descriptionLength > 500) {
            throw new HttpException(400, 'Názov môže mať najviac 50 a popis 500 znakov.');
        }

        $exercise = new Exercise();
        $exercise->setFromRequest($request, ['name', 'description']);
        $exercise->name = $name;
        $exercise->description = $description;
        $exercise->userId = (int)$this->user->getId();
        $exercise->save();

        return $this->redirect($this->url('exercise.index'));
    }

    public function delete_exercise(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = $request->post('id');
        if (!is_string($id) || !ctype_digit($id) || (int)$id < 1) {
            throw new HttpException(400, 'Neplatné ID cviku.');
        }

        $exercise = Exercise::getOne((int)$id);
        if ($exercise === null || $exercise->userId !== (int)$this->user->getId()) {
            throw new HttpException(404, 'Cvik neexistuje alebo nemáte oprávnenie ho odstrániť.');
        }

        $exercise->delete();

        return $this->redirect($this->url('exercise.index'));
    }

    public function edit_exercise(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = $request->post('id');
        if (!is_string($id) || !ctype_digit($id) || (int)$id < 1) {
            throw new HttpException(400, 'Neplatné ID cviku.');
        }

        $exercise = Exercise::getOne((int)$id);
        if ($exercise === null || $exercise->userId !== (int)$this->user->getId()) {
            throw new HttpException(404, 'Cvik neexistuje alebo nemáte oprávnenie ho upraviť.');
        }

        $name = $request->post('name');
        $description = $request->post('description');
        if (!is_string($name) || !is_string($description)) {
            throw new HttpException(400, 'Zadajte platný názov a popis cviku.');
        }

        $name = trim($name);
        $description = trim($description);
        $nameLength = preg_match_all('/./us', $name);
        $descriptionLength = preg_match_all('/./us', $description);

        if ($name === '') {
            throw new HttpException(400, 'Názov cviku je povinný.');
        }
        if ($nameLength === false || $descriptionLength === false) {
            throw new HttpException(400, 'Názov alebo popis obsahuje neplatný text.');
        }
        if ($nameLength > 50 || $descriptionLength > 500) {
            throw new HttpException(400, 'Názov môže mať najviac 50 a popis 500 znakov.');
        }

        $exercise->name = $name;
        $exercise->description = $description;
        $exercise->save();

        return $this->redirect($this->url('exercise.index'));

    }

}
