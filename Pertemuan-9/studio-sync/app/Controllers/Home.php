<?php

namespace App\Controllers;

use App\Models\StudioModel;

class Home extends BaseController
{
    public function index(): string
    {
        $studioModel  = new StudioModel();
        $selectedType = $this->request->getGet('type');
        $selectedType = is_string($selectedType) && in_array($selectedType, StudioModel::ROOM_TYPES, true)
            ? $selectedType
            : null;

        $studios = $studioModel->getFiltered($selectedType);

        return view('home/index', [
            'title'        => 'StudioSync — Booking Studio Musik Profesional',
            'studios'      => $studios,
            'roomTypes'    => StudioModel::ROOM_TYPES,
            'selectedType' => $selectedType,
        ]);
    }
}
