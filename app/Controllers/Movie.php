<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MovieModel;
use CodeIgniter\HTTP\ResponseInterface;

class Movie extends BaseController
{

    public function list()
    {
        $model = new MovieModel();

        $data['movies'] = $model->findAll();

        return view('/movies/list', $data);
    }

    public function create()
    {
        return view('/movies/create');
    }

    public function edit($id)
    {
        $model = new MovieModel();

        $data['movies'] = $model->find($id);

        return view('/movies/edit', $data);
    }

    public function editstore($id)
    {
        $model = new MovieModel();

        $model->update($id, [
            'name' => $this->request->getPost('name'),
            'anio' => $this->request->getPost('anio'),
            'category' => $this->request->getPost('category')
        ]);

        return redirect()->to('/movies/list');
    }

    public function store()
    {
        $model = new MovieModel();

        $model->insert([
            'name' => $this->request->getPost('name'),
            'anio' => $this->request->getPost('anio'),
            'category' => $this->request->getPost('category'),
        ]);

        return redirect()->to('movies/list');
    }

    public function delete($id)
    {
        $model = new MovieModel();

        $model->delete($id);

        return redirect()->to('/movies/list');
    }
}
