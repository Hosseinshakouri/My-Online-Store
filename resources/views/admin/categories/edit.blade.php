@extends('layouts.admin.master')

@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 mt-4">
        <div class="col-12">
          <h1 class="m-0 text-dark">
            <a class="nav-link drawer" data-widget="pushmenu" href="#"><i class="fa fa-bars"></i></a>
            دسته بندی ها / به روز رسانی {{$category->title}}
            <a class="btn btn-primary float-left text-white py-2 px-4" href="{{ route('admin.categories.all') }}">
              بازگشت به صفحه دسته بندی ها
            </a>
          </h1>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <!-- نمایش پیام‌های خطا -->
      @include('errors.message')

      <!-- Form to add category -->
      <div class="row mt-5">
        <div class="col-md-12">
          <div class="card card-default">
            <form action="{{ route('admin.categories.update', $category -> id) }}" method="POST">
              @csrf
              @method('put')
              <input type="hidden" name="category_id" value="{{$category->id}}">
              <div class="card-body">
                <div class="row">
                  <!-- Slug Field -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="slug">نامک</label>
                      <input type="text" class="form-control" name="slug" id="slug" placeholder="نامک را وارد کنید" value="{{$category->slug}}">
                      @error('slug')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                  
                  <!-- Title Field -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="title">عنوان</label>
                      <input type="text" class="form-control" name="title" id="title" placeholder="عنوان را وارد کنید" value="{{ $category->title }}">
                      @error('title')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>

              <!-- Form Submit Button -->
              <div class="card-footer">
                <button type="submit" class="btn btn-primary float-left">ابدیت کردن</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
