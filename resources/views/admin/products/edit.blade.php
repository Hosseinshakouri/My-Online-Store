@extends('layouts.admin.master')

@section('content')

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2 mt-4">
          <div class="col-12">
            <h1 class="m-0 text-dark">
                <a class="nav-link drawer" data-widget="pushmenu" href="#"><i class="fa fa-bars"></i></a>
                محصولات / ویرایش {{$product->title}}
                <a class="btn btn-primary float-left text-white py-2 px-4" href="{{ route('admin.products.all')}}">بازگشت به صفحه محصولات</a>
            </h1>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
          @include('errors.message')
          <div class="row mt-5">
              <div class="col-md-12">
                  <div class="card card-default">
                      <!-- استفاده از متد PUT برای ویرایش محصول -->
                      <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <!-- متد PUT برای بروزرسانی محصول -->
                          
                          <div class="card-body">
                              <div class="row">
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>عنوان</label>
                                          <input type="text" class="form-control" name="title" value="{{ old('title', $product->title) }}" placeholder="عنوان را وارد کنید">
                                          @error('title')
                                              <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                      </div>
                                  </div>
                                  <div class="col-md-3">
                                      <div class="form-group">
                                          <label>دسته بندی</label>
                                          <select class="form-control" name="category_id">
                                              @foreach ($categories as $category)
                                              <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>{{ $category->title }}</option>
                                              @endforeach
                                          </select>
                                          @error('category_id')
                                              <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                      </div>
                                  </div>
                                  <div class="col-md-3">
                                      <div class="form-group">
                                          <label>قیمت</label>
                                          <input type="text" class="form-control" name="price" value="{{ old('price', $product->price) }}" placeholder="قیمت را وارد کنید">
                                          @error('price')
                                              <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                      </div>
                                  </div>
                              </div>
                              <div class="row">
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>تصویر شاخص</label>
                                          <input class="form-control" type="file" name="thumbnail_url">
                                          @error('thumbnail_url')
                                              <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                      </div>

                                      <img src="/{{$product->thumbnail_url}}" alt=""  width="100px" height="100px">
                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>تصویر محصول</label>
                                          <input class="form-control" type="file" name="demo_url">
                                          @error('demo_url')
                                              <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                      </div>
                                      <img src="/{{$product->demo_url}}" alt=""  width="100px" height="100px">

                                  </div>
                                  <div class="col-md-4">
                                      <div class="form-group">
                                          <label>سورس اصلی محصول</label>
                                          <input class="form-control" type="file" name="source_url">
                                          @error('source_url')
                                              <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                      </div>

                                      <a href="{{ route('admin.products.download.source', $product->id) }}" class="btn btn-default btn-icons" title="لینک دانلود">دانلود سورس اصلی</a>

                                  </div>
                              </div>
                              <div class="form-group">
                                  <label>توضیحات</label>
                                  <textarea name="description" id="editor">{{$product->description}}</textarea>
                              </div>
                          </div>

                          <div class="card-footer">
                              <button type="submit" class="btn btn-primary float-left">بروزرسانی محصول</button>
                          </div>
                      </form>
                  </div>
              </div>
          </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
  <script>
      CKEDITOR.replace('editor');
  </script>

@endsection
