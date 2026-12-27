@extends('frontend.layouts.master')

@section('title', $page->title . ' | ' . (get_setting('com_name') ?: 'FaizansBD.com'))

@section('content')
<div class="shein-container dp-container">
    <!-- Breadcrumb -->
    <div style="font-size: 11.5px; color: #767676; margin-bottom: 18px; display: flex; flex-wrap: wrap; gap: 4px 6px; align-items: center;">
        <a href="{{ route('frontend.home') }}" style="color: #444;">Home</a>
        <span>/</span>
        <span>{{ $page->section_label }}</span>
        <span>/</span>
        <span style="color: #111; font-weight: 700;">{{ $page->title }}</span>
    </div>

    <div class="dynamic-page-grid">
        <!-- Sidebar Navigation -->
        <aside class="dp-sidebar">
            @foreach (\App\Models\Page::SECTIONS as $secKey => $secLabel)
                @php
                    $secItems = $footerPagesBySection->get($secKey, collect());
                @endphp
                @if ($secItems->isNotEmpty())
                    <div style="margin-bottom: 18px;">
                        <h4 style="font-size: 12px; font-weight: 800; color: #111; text-transform: uppercase; letter-spacing: 0.4px; margin: 0 0 8px; padding-bottom: 6px; border-bottom: 1px solid #e5e5e5;">
                            {{ $secLabel }}
                        </h4>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            @foreach ($secItems as $item)
                                @php $isActive = ($item->slug === $page->slug); @endphp
                                <li style="margin-bottom: 4px;">
                                    <a href="{{ route('frontend.page', $item->slug) }}"
                                       style="display: block; padding: 6px 10px; border-radius: 4px; font-size: 13px; text-decoration: none; color: {{ $isActive ? '#FA2C19' : '#444' }}; font-weight: {{ $isActive ? '700' : '500' }}; background: {{ $isActive ? '#FFF1F0' : 'transparent' }};">
                                        {{ $item->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        </aside>

        <!-- Main Page Content -->
        <article class="dp-article">
            <h1 class="dp-title">
                {{ $page->title }}
            </h1>
            <div style="font-size: 11.5px; color: #888; margin-bottom: 24px; padding-bottom: 14px; border-bottom: 1px solid #eee;">
                Last updated: {{ $page->updated_at ? $page->updated_at->format('d M Y') : date('d M Y') }}
            </div>

            <div class="dynamic-page-content" style="font-size: 14px; color: #333; line-height: 1.85;">
                @if (!empty($page->content))
                    {!! $page->content !!}
                @else
                    <p style="color: #777;">Content for this page will be updated soon.</p>
                @endif
            </div>
        </article>
    </div>
</div>

<style>
    .dp-container { max-width: 1240px; margin: 0 auto; padding: 28px 20px 80px; }
    .dynamic-page-grid { display: grid; grid-template-columns: 260px minmax(0, 1fr); gap: 32px; align-items: start; }
    .dp-sidebar { background: #fafafa; border: 1px solid #eeeeee; border-radius: 6px; padding: 20px; min-width: 0; }
    .dp-article { background: #ffffff; border: 1px solid #eeeeee; border-radius: 6px; padding: 34px 38px; box-shadow: 0 2px 12px rgba(0,0,0,0.03); min-width: 0; }
    .dp-title { font-size: 26px; font-weight: 900; color: #111; margin: 0 0 6px; letter-spacing: 0.2px; }
    .dynamic-page-content { overflow-x: auto; word-break: break-word; }
    .dynamic-page-content img { max-width: 100%; height: auto; }
    .dynamic-page-content h2, .dynamic-page-content h3, .dynamic-page-content h4 {
        color: #111;
        font-weight: 800;
        margin: 18px 0 8px;
    }
    .dynamic-page-content p { margin: 0 0 12px; }
    .dynamic-page-content ul, .dynamic-page-content ol { padding-left: 22px; margin: 0 0 14px; }
    .dynamic-page-content li { margin-bottom: 6px; }
    .dynamic-page-content table { width: 100%; border-collapse: collapse; margin: 14px 0; min-width: 320px; }
    .dynamic-page-content table th, .dynamic-page-content table td { border: 1px solid #e5e7eb; padding: 9px 12px; text-align: left; font-size: 13px; }
    .dynamic-page-content table th { background: #f8fafc; font-weight: 700; }
    @media (max-width: 820px) {
        .dp-container { padding: 16px 12px 54px; }
        .dynamic-page-grid { grid-template-columns: 1fr; gap: 18px; }
        .dp-article { order: 1; padding: 20px 16px; }
        .dp-sidebar { order: 2; padding: 16px; }
        .dp-title { font-size: 21px; }
    }
</style>
@endsection
