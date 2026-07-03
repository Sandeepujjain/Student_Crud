<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Student_model extends CI_Model
{

    private $table = "students";

    public function getAllStudents()
    {
        return $this->db->order_by('student_id', 'DESC')
            ->get($this->table)
            ->result_array();
    }

    public function insertStudent($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function getStudentById($student_id)
    {
        return $this->db
            ->where('student_id', $student_id)
            ->get($this->table)
            ->row_array();
    }

    public function updateStudent($student_id, $data)
    {
        return $this->db
            ->where('student_id', $student_id)
            ->update($this->table, $data);
    }

    public function deleteStudent($student_id)
    {
        return $this->db
            ->where('student_id', $student_id)
            ->delete($this->table);
    }
}
