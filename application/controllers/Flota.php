<?php
    defined('BASEPATH') OR exit('No direct script access allowed');
    class Flota extends CI_Controller{
        public $flota_model;

        public function __construct()
        {
            parent::__construct();
            $this->load->model('flota_model');
            $this->load->library('form_validation');
        }
        //READ
        public function index(){
            $data['flotas']= $this->flota_model->get_all();
            $this->load->view('/flotas/index', $data);
        }

        //CREATE
        public function crear(){
            $this->load->view('flotas/form');
        }
        
        //Create - guardar en la bd
        public function guardar(){
            //validacion
            $this->form_validation->set_rules('marca', 'Marca', 'required');
            $this->form_validation->set_rules('modelo', 'Modelo', 'required');
            $this->form_validation->set_rules('placa', 'Placa', 'required');
            $this->form_validation->set_rules('anio_fabricacion', 'Anio_fabricación', 'required');

            if($this->form_validation->run() == FALSE){
                $this->load->view('/flotas/form');
            } else{
                $data = [
                    'marca' => $this->input->post('marca'),
                    'modelo' => $this->input->post('modelo'),
                    'placa' => $this->input->post('placa'),
                    'anio_fabricacion' => $this->input->post('anio_fabricacion'),
                ];
                $this->flota_model->crear($data);
                redirect('flota', 'refresh');
            }

    }
    //UPDATE - mostrar formulario
    public function editar($id){
        $data['flota'] = $this->flota_model->get_by_id($id);
        $this->load->view('flotas/form', $data);
    }

    //UPDATE - con la bd
    public function actualizar($id){
        //validacion
        $this->form_validation->set_rules('marca', 'Marca', 'required');
        $this->form_validation->set_rules('modelo', 'Modelo', 'required');
        $this->form_validation->set_rules('placa', 'Placa', 'required');
        $this->form_validation->set_rules('anio_fabricacion', 'Anio_fabricación', 'required');

        if($this->form_validation->run() == FALSE){
            $data['flota'] = $this->flota_model->get_by_id($id);
            $this->load->view('flotas/form', $data);
        } else{
            $data = [
                'marca' => $this->input->post('marca'),
                'modelo' => $this->input->post('modelo'),
                'placa' => $this->input->post('placa'),
                'anio_fabricacion' => $this->input->post('anio_fabricacion'),
            ];
            $this->flota_model->actualizar($id, $data);
            redirect('flota', 'refresh');
        }
    }
    //eliminar
    public function eliminar($id){
        $this->flota_model->eliminar($id);
        redirect('flota', 'refresh');
    }
}