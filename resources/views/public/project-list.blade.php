@extends('public.layouts.app')

@section('content')

    @include('public.layouts.breadcrumb', ['title' => 'Проекты'])
    <section class="course-list-view py-120">
        <div class="container">
            <div class="row">

                {{-- SIDEBAR --}}
                <div class="col-lg-4">
                    <div class="sidebar rounded-12 bg-main-25 p-32 border border-neutral-30">

                        <form action="{{ route('project-list') }}" method="GET">

                            <div class="flex-between mb-24">
                                <h4 class="mb-0">Фильтр</h4>
                            </div>

                            {{-- SEARCH --}}
                            <div class="position-relative">
                                <input name="search" value="{{ request('search') }}" type="text" class="common-input pe-48 rounded-pill" placeholder="Поиск по названию">
                                <button class="text-neutral-500 text-xl d-flex position-absolute top-50 translate-middle-y inset-inline-end-0 me-24 hover-text-main-600">
                                    <i class="ph-bold ph-magnifying-glass"></i>
                                </button>
                            </div>

                            <span class="d-block border border-neutral-30 border-dashed my-24"></span>

                            {{-- TAGS --}}
                            <h6 class="text-lg mb-24 fw-medium">Теги</h6>

                            <div class="d-flex flex-column gap-16">
                                @foreach($allTags as $tag)
                                    <label class="form-check common-check mb-0">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="tag[]"
                                            value="{{ $tag }}"
                                            @checked(collect(request('tag'))->contains($tag))
                                        >
                                        <span class="form-check-label fw-normal">{{ $tag }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <span class="d-block border border-neutral-30 border-dashed my-24"></span>

                            <button type="submit" class="btn btn-main rounded-pill w-100 mb-12">Применить</button>
                            <a href="{{ route('project-list') }}" class="btn btn-outline-main rounded-pill w-100">Сбросить</a>

                        </form>

                    </div>
                </div>

                {{-- LIST --}}
                <div class="col-lg-8">
                    <div class="course-list-wrapper">

                        {{-- TOP BAR --}}
                        <div class="flex-between gap-16 flex-wrap mb-40">
                        <span class="text-neutral-500">
                            Показано {{ $projects->count() }} из {{ $projects->total() }} проектов
                        </span>

                            <select name="sort" form="sortForm" class="form-select ps-20 pe-28 py-8 fw-medium rounded-pill bg-main-25 border border-neutral-30 text-neutral-700">
                                <option value="">Без сортировки</option>
                                <option value="newest" @selected(request('sort')=='newest')>Новые</option>
                                <option value="popular" @selected(request('sort')=='popular')>Популярные</option>
                            </select>
                        </div>

                        {{-- PROJECT LIST --}}
                        <div class="row gy-4">

                            @foreach ($projects as $project)
                                <div class="col-12">
                                    <div class="course-item bg-main-25 rounded-16 p-12 h-100 border border-neutral-30 list-view">

                                        {{-- IMAGE --}}
                                        <div class="course-item__thumb rounded-12 overflow-hidden position-relative">
                                            <img src="{{ asset('storage/' . $project->image) }}" class="course-item__img rounded-12 cover-img transition-2" alt="image">
                                        </div>

                                        {{-- CONTENT --}}
                                        <div class="course-item__content flex-grow-1">

                                            <h4 class="mb-28">
                                                <a href="#" class="link text-line-2">{{ $project->title }}</a>
                                            </h4>

                                            <p class="text-neutral-700 mb-16">{{ Str::limit($project->description, 120) }}</p>

                                            {{-- TAGS --}}
                                            <div class="mb-16">
                                                @foreach($project->tags ?? [] as $tag)
                                                    <span class="badge bg-main-600 text-white me-2">{{ $tag }}</span>
                                                @endforeach
                                            </div>

                                            {{-- ACTION --}}
                                            <div class="flex-between gap-8 pt-24 border-top border-neutral-50 mt-28 border-dashed border-0">

                                                @if($project->github_link)
                                                    <a href="{{ $project->github_link }}" target="_blank" class="text-main-600 fw-semibold">
                                                        GitHub →
                                                    </a>
                                                @endif

                                                @if($project->demo_url)
                                                    <a href="{{ $project->demo_url }}" target="_blank" class="text-main-two-600 fw-semibold">
                                                        Demo →
                                                    </a>
                                                @endif

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        {{-- PAGINATION --}}
                        <div class="mt-40">
                            {{ $projects->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

