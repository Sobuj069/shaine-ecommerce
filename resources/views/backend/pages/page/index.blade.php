@extends('backend.layouts.master')
@section('section-title', __('Pages'))
@section('page-title', __('Footer & Static Pages'))

@section('action-button')
    <a href="{{ route('page.create') }}" class="btn add_list_btn">
        <i class="mr-2 feather icon-plus"></i>
        {{ __('Add New Page') }}
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30 card_style">
                <div class="card-body">
                    <form action="{{ route('page.index') }}" method="GET" class="mb-3">
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <label class="form-label font-weight-bold mb-1">{{ __('Filter by Footer Section') }}</label>
                                <select name="section" class="form-control select2">
                                    <option value="">{{ __('All Sections') }}</option>
                                    @foreach ($sections as $key => $label)
                                        <option value="{{ $key }}" {{ request('section') === $key ? 'selected' : '' }}>{{ __($label) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('page.index') }}" class="btn add_list_btn_reset">{{ __('Reset') }}</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped text-center align-middle">
                            <thead class="header_bg">
                                <tr>
                                    <th class="header_style_left">#</th>
                                    <th class="text-left">{{ __('Title') }}</th>
                                    <th>{{ __('Footer Section') }}</th>
                                    <th class="text-left">{{ __('URL / Slug') }}</th>
                                    <th>{{ __('Order') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th class="header_style_right">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pages as $page)
                                    <tr>
                                        <td class="table_data_style_left">{{ $pages->firstItem() + $loop->index }}</td>
                                        <td class="text-left font-weight-bold text-dark">{{ $page->title }}</td>
                                        <td>
                                            <span class="badge badge-info px-2 py-1">{{ __($page->section_label) }}</span>
                                        </td>
                                        <td class="text-left">
                                            <a href="{{ route('frontend.page', $page->slug) }}" target="_blank" class="text-primary" style="font-size: 12.5px;">
                                                /page/{{ $page->slug }} <i class="feather icon-external-link"></i>
                                            </a>
                                        </td>
                                        <td>{{ $page->order_num }}</td>
                                        <td>
                                            <button type="button"
                                                class="btn btn-sm btn-toggle-page-status {{ $page->status ? 'btn-success' : 'btn-outline-secondary' }}"
                                                data-url="{{ route('page.toggle-status', $page->id) }}"
                                                style="font-size: 11px; padding: 3px 10px; font-weight: 700;">
                                                <i class="feather {{ $page->status ? 'icon-eye' : 'icon-eye-off' }} mr-1"></i>
                                                <span>{{ $page->status ? __('Active') : __('Hidden') }}</span>
                                            </button>
                                        </td>
                                        <td class="table_data_style_right">
                                            <a href="{{ route('page.edit', $page->id) }}" class="btn btn-sm btn-primary mr-1" title="{{ __('Edit') }}">
                                                <i class="feather icon-edit"></i>
                                            </a>
                                            <form action="{{ route('page.destroy', $page->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('{{ __('Delete this page?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="{{ __('Delete') }}">
                                                    <i class="feather icon-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-danger">{{ __('No Pages Available') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination justify-content-center mt-3">
                        {{ $pages->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).on('click', '.btn-toggle-page-status', function() {
            var $btn = $(this);
            $btn.prop('disabled', true);
            $.ajax({
                url: $btn.data('url'),
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function(res) {
                    if (res.success) {
                        if (res.status) {
                            $btn.removeClass('btn-outline-secondary').addClass('btn-success');
                            $btn.find('i').removeClass('icon-eye-off').addClass('icon-eye');
                            $btn.find('span').text('{{ __("Active") }}');
                        } else {
                            $btn.removeClass('btn-success').addClass('btn-outline-secondary');
                            $btn.find('i').removeClass('icon-eye').addClass('icon-eye-off');
                            $btn.find('span').text('{{ __("Hidden") }}');
                        }
                        if (typeof toastMagic !== 'undefined') toastMagic.success(res.message);
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false);
                }
            });
        });
    </script>
@endpush
