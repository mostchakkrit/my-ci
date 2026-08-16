<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Articles extends BaseController
{
  public function index()
  {
    $model  = new ArticleModel();
    $data = [
      'title' => 'Articles',
      'articles' => $model->findAll()
    ];

    return view('articles/index', $data);
  }
  public function create()
  {
    return view('articles/create');
  }

  public function store()
  {
    // กฎการตรวจสอบข้อมูล
    $rules = [
      'title' => 'required|min_length[3]|max_length[255]',
      'body'  => 'required|min_length[10]',
    ];

    if (!$this->validate($rules)) {
      // ถ้าข้อมูลไม่ผ่าน validation ส่งกลับไปหน้าฟอร์มเดิม พร้อม error
      return view('articles/create', [
        'validation' => $this->validator
      ]);
    }

    // ถ้าผ่าน validation แล้ว insert ลง database
    $model = new ArticleModel();
    $model->insert([
      'title' => $this->request->getPost('title'),
      'body'  => $this->request->getPost('body'),
    ]);

    return redirect()->to('/articles');
  }
}
