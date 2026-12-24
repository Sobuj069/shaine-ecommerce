@extends('backend.layouts.master')
@section('section-title', __('Category'))
@section('page-title', __('Child Category List'))

@section('action-button')
    <a href="{{ route('sub-category.index') }}" class="btn add_list_btn mr-2" style="background-color: #6c757d; border-color: #6c757d;">
        <i class="mr-2 feather icon-list"></i>
        {{ __('Sub Categories') }}
    </a>
    @if (check_permission('child-category.store'))
        <a href="#" data-toggle="modal" data-target="#addModal" class="btn add_list_btn">
            <i class="mr-2 feather icon-plus"></i>
            {{ __('Add Child Category') }}
        </a>
    @endif
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30 card_style">
                <div class="card-body">
                    {{-- Filter Bar --}}
                    <form action="{{ route('child-category.index') }}" method="GET" class="mb-3">
                        <div class="row align-items-end">
                            <div class="col-md-4 mb-2">
                                <label class="form-label font-weight-bold mb-1">{{ __('Category') }}</label>
                                <select name="category_id" class="form-control select2">
                                    <option value="">{{ __('All Categories') }}</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label font-weight-bold mb-1">{{ __('Sub Category') }}</label>
                                <select name="sub_category_id" class="form-control select2">
                                    <option value="">{{ __('All Sub Categories') }}</option>
                                    @foreach ($subCategories as $sub)
                                        <option value="{{ $sub->id }}" {{ request('sub_category_id') == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <a href="{{ route('child-category.index') }}" class="btn add_list_btn_reset">{{ __('Reset') }}</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table id="datatable-buttons" class="table table-striped text-center">
                            <thead class="header_bg">
                                <tr>
                                    <th class="header_style_left">{{ __('#') }}</th>
                                    <th>{{ __('Image') }}</th>
                                    <th>{{ __('Category') }}</th>
                                    <th>{{ __('Sub Category') }}</th>
                                    <th>{{ __('Child Category Name') }}</th>
                                    <th>{{ __('Order') }}</th>
                                    <th>{{ __('Total Products') }}</th>
                                    <th class="header_style_right">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($childCategories as $data)
                                    @php
                                        $count_prod = App\Models\Product::where('child_category_id', $data->id)->count();
                                    @endphp
                                    <tr>
                                        <td class="table_data_style_left">{{ $childCategories->firstItem() + $loop->index }}</td>
                                        <td>
                                            <img src="{{ $data->image_url }}" alt="{{ $data->name }}" style="width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 1px solid #eee; background: #fafafa;">
                                        </td>
                                        <td>
                                            <span class="badge badge-primary" style="font-size: 12px; padding: 5px 10px;">
                                                {{ $data->category?->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary" style="font-size: 12px; padding: 5px 10px;">
                                                {{ $data->subCategory?->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="font-weight-bold">{{ $data->name }}</td>
                                        <td>{{ $data->order_num ?? 0 }}</td>
                                        <td>
                                            <span class="badge badge-info" style="font-size: 12px; padding: 4px 8px;">
                                                {{ $count_prod }} {{ __('Products') }}
                                            </span>
                                        </td>
                                        <td class="table_data_style_right">
                                            <div class="dropdown">
                                                <button class="btn add_list_btn btn-sm dropdown-toggle" type="button"
                                                    id="dropdownMenuButton-{{ $data->id }}" data-toggle="dropdown">
                                                    {{ __('Action') }}
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton-{{ $data->id }}">
                                                    @if (check_permission('child-category.update'))
                                                        <a href="#" data-toggle="modal"
                                                            data-target="#editModal-{{ $data->id }}"
                                                            class="dropdown-item text-primary">
                                                            <i class="feather icon-edit"></i> {{ __('Edit') }}
                                                        </a>
                                                    @endif

                                                    @if (check_permission('child-category.destroy'))
                                                        @if ($count_prod < 1)
                                                            <a href="#" data-toggle="modal"
                                                                data-target="#deleteModal-{{ $data->id }}"
                                                                class="dropdown-item text-danger">
                                                                <i class="feather icon-trash"></i> {{ __('Delete') }}
                                                            </a>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center no_data_style text-danger">{{ __('No Child Category Available') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Loop for edit/delete modals --}}
                    @foreach ($childCategories as $data)
                        {{-- Edit Modal --}}
                        <form action="{{ route('child-category.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <x-edit-modal title="{{ __('Edit Child Category') }}" id="{{ $data->id }}">
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Parent Category *') }}</label>
                                    <select name="category_id" class="form-control select2 edit-category-select" data-target="#editSubCategory-{{ $data->id }}" required style="width: 100%;">
                                        <option value="">{{ __('Select Category') }}</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ $data->category_id == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Sub Category *') }}</label>
                                    <select name="sub_category_id" id="editSubCategory-{{ $data->id }}" class="form-control select2" required style="width: 100%;">
                                        <option value="">{{ __('Select Sub Category') }}</option>
                                        @foreach (\App\Models\SubCategory::where('category_id', $data->category_id)->orderBy('name', 'asc')->get() as $sub)
                                            <option value="{{ $sub->id }}" {{ $data->sub_category_id == $sub->id ? 'selected' : '' }}>
                                                {{ $sub->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Child Category Name *') }}</label>
                                    <input type="text" class="form-control" name="name" placeholder="{{ __('Enter Child Category Name') }}"
                                        required value="{{ $data->name }}">
                                </div>
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Order Priority') }}</label>
                                    <input type="number" class="form-control" name="order_num" placeholder="0" value="{{ $data->order_num ?? 0 }}">
                                </div>
                                <div class="mb-3 col-md-12 text-left">
                                    <label class="form-label font-weight-bold">{{ __('Child Category Image') }}</label>
                                    @if($data->image)
                                        <div class="mb-2">
                                            <img src="{{ $data->image_url }}" alt="Preview" style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 1px solid #ddd;">
                                        </div>
                                    @endif
                                    <input type="file" class="form-control-file border p-1 rounded" name="image" accept="image/avif,image/webp,image/*">
                                    <small class="text-muted">{{ __('Recommended square image (e.g. 240x240 px)') }}</small>
                                </div>
                            </x-edit-modal>
                        </form>

                        {{-- Delete Modal --}}
                        <form action="{{ route('child-category.destroy', $data->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <x-delete-modal title="{{ __('Child Category') }}" id="{{ $data->id }}" />
                        </form>
                    @endforeach

                    <div class="pagination justify-content-center mt-3">
                        {{ $childCategories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Add Modal --}}
    <form action="{{ route('child-category.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <x-add-modal title="{{ __('Add Child Category') }}">
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Parent Category *') }}</label>
                <select name="category_id" id="addChildCatParent" class="form-control select2" required style="width: 100%;">
                    <option value="">{{ __('Select Category') }}</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Sub Category *') }}</label>
                <select name="sub_category_id" id="addChildCatSub" class="form-control select2" required style="width: 100%;">
                    <option value="">{{ __('Select Sub Category') }}</option>
                </select>
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Child Category Name *') }}</label>
                <input type="text" class="form-control" name="name" placeholder="{{ __('Enter Child Category Name') }}" required>
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Order Priority') }}</label>
                <input type="number" class="form-control" name="order_num" placeholder="0" value="0">
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Child Category Image') }}</label>
                <input type="file" class="form-control-file border p-1 rounded" name="image" accept="image/avif,image/webp,image/*">
                <small class="text-muted">{{ __('Recommended square image (e.g. 240x240 px)') }}</small>
            </div>
        </x-add-modal>
    </form>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            function loadSubCategories(categoryId, $targetSelect, selectedId = null) {
                $targetSelect.empty().append('<option value="">{{ __("Select Sub Category") }}</option>');
                if (!categoryId) {
                    $targetSelect.trigger('change');
                    return;
                }
                $.ajax({
                    url: "{{ route('sub-category.by-category') }}",
                    type: "GET",
                    data: { category_id: categoryId },
                    success: function(data) {
                        $.each(data, function(idx, item) {
                            var isSel = selectedId && String(selectedId) === String(item.id);
                            $targetSelect.append(new Option(item.name, item.id, isSel, isSel));
                        });
                        $targetSelect.trigger('change');
                    }
                });
            }

            $(document).on('change', '#addChildCatParent', function() {
                loadSubCategories($(this).val(), $('#addChildCatSub'));
            });

            $(document).on('change', '.edit-category-select', function() {
                var targetSelector = $(this).data('target');
                loadSubCategories($(this).val(), $(targetSelector));
            });

            $('.modal').on('shown.bs.modal', function() {
                var $modal = $(this);
                $modal.find('.select2').each(function() {
                    $(this).select2({
                        dropdownParent: $modal,
                        width: '100%'
                    });
                });
            });
        });
    </script>
@endpush
