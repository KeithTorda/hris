<?php

class LocationController extends Controller {
    private $locationModel;

    public function __construct() {
        $this->locationModel = $this->model('Location');
    }

    public function regions() {
        $regions = $this->locationModel->getRegions();
        $this->json($regions);
    }

    public function provinces($regionId) {
        $provinces = $this->locationModel->getProvinces($regionId);
        $this->json($provinces);
    }

    public function municipalities($provinceId) {
        $municipalities = $this->locationModel->getMunicipalities($provinceId);
        $this->json($municipalities);
    }

    public function barangays($municipalityId) {
        $barangays = $this->locationModel->getBarangays($municipalityId);
        $this->json($barangays);
    }
}
