@extends('backend.layouts.master')
@section('section-title', __('Pages'))
@section('page-title', __('Edit Page'))

@section('action-button')
    <a href="{{ route('frontend.page', $page->slug) }}" target="_blank" class="btn btn-outline-primary mr-2">
        <i class="mr-1 feather icon-external-link"></i>
        {{ __('View Live') }}
    </a>
    <a href="{{ route('page.index') }}" class="btn add_list_btn">
        <i class="mr-2 feather icon-list"></i>
        {{ __('All Pages') }}
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card m-b-30 card_style">
                <div class="card-body">
                    <form action="{{ route('page.update', $page->id) }}" method="POST" class="row g-3">
                        @csrf
                        @method('PUT')
                        <div class="col-md-6 mt-2">
                            <label class="form-label font-weight-bold">{{ __('Page Title *') }}</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $page->title) }}" required>
                            <div class="text-danger small">{{ $errors->first('title') }}</div>
                        </div>

                        <div class="col-md-6 mt-2">
                            <label class="form-label font-weight-bold">{{ __('URL Slug') }}</label>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug', $page->slug) }}">
                            <small class="text-muted">{{ __('Live URL:') }} <code>/page/{{ $page->slug }}</code></small>
                        </div>

                        <div class="col-md-4 mt-2">
                            <label class="form-label font-weight-bold">{{ __('Footer Section *') }}</label>
                            <select name="section" class="form-control select2" required>
                                @foreach ($sections as $key => $label)
                                    <option value="{{ $key }}" {{ old('section', $page->section) === $key ? 'selected' : '' }}>{{ __($label) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mt-2">
                            <label class="form-label font-weight-bold">{{ __('Display Order') }}</label>
                            <input type="number" name="order_num" class="form-control" value="{{ old('order_num', $page->order_num) }}">
                        </div>

                        <div class="col-md-4 mt-2">
                            <label class="form-label font-weight-bold">{{ __('Status') }}</label>
                            <select name="status" class="form-control select2">
                                <option value="1" {{ old('status', $page->status ? '1' : '0') == '1' ? 'selected' : '' }}>{{ __('Active (Show in Footer)') }}</option>
                                <option value="0" {{ old('status', $page->status ? '1' : '0') == '0' ? 'selected' : '' }}>{{ __('Hidden') }}</option>
                            </select>
                        </div>

                        <div class="col-md-12 mt-3">
                            <label class="form-label font-weight-bold">{{ __('Page Content') }}</label>
                            <textarea name="content" id="pageContent" class="form-control summernote" rows="8">{!! old('content', $page->content) !!}</textarea>
                        </div>

                        <div class="col-12 mt-3 text-center">
                            <button type="submit" class="btn save_btn">{{ __('Update Page') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            if ($.fn.summernote) {
                $('#pageContent').summernote({
                    placeholder: '{{ __("Write page content here...") }}',
                    height: 280,
                });
            }
        });
    </script>
@endpush
