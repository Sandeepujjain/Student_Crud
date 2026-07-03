<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();

		$this->load->model('Student_model');
	}

	public function index()
	{
		$this->load->view('student_view');
	}

	public function fetchStudents()
	{


		$students = $this->Student_model->getAllStudents();

		echo json_encode($students);
	}


	public function saveStudent()
	{

		$data = array(

			'student_name' => $this->input->post('student_name'),

			'age' => $this->input->post('age'),

			'contact' => $this->input->post('contact'),

			'address' => $this->input->post('address')

		);

		$insert = $this->Student_model->insertStudent($data);

		if ($insert) {

			echo json_encode(array(

				"status" => true,

				"message" => "Student Saved Successfully"

			));
		} else {

			echo json_encode(array(

				"status" => false,

				"message" => "Failed"

			));
		}
	}

	public function editStudent()
	{

		$student_id = $this->input->post('student_id');

		$student = $this->Student_model->getStudentById($student_id);

		echo json_encode($student);
	}

	public function updateStudent()
	{

		$student_id = $this->input->post('student_id');

		$data = array(

			'student_name' => $this->input->post('student_name'),

			'age' => $this->input->post('age'),

			'contact' => $this->input->post('contact'),

			'address' => $this->input->post('address')

		);

		$update = $this->Student_model->updateStudent($student_id, $data);

		if ($update) {

			echo json_encode(array(

				"status" => true,

				"message" => "Student Updated Successfully"

			));
		} else {

			echo json_encode(array(

				"status" => false,

				"message" => "Update Failed"

			));
		}
	}

	public function deleteStudent()
	{
		$student_id = $this->input->post('student_id');

		$delete = $this->Student_model->deleteStudent($student_id);

		if ($delete) {
			echo json_encode([
				"status" => true,
				"message" => "Student Deleted Successfully"
			]);
		} else {
			echo json_encode([
				"status" => false,
				"message" => "Delete Failed"
			]);
		}
	}
}
