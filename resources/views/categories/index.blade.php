
@extends('layouts.app')

@section('title', __('ui.category_title'))
@section('page-title', __('ui.category_page_title'))

@section('breadcrumb')
    {{ __('ui.dashboard') }} / {{ __('ui.master_data') }} / {{ __('ui.categories') }}
@endsection

@section('content')

    <div class="page-heading">
        <div>
            <span class="dashboard-eyebrow">{{ __('ui.master_data_management') }}</span>
            <h1>{{ __('ui.category_management') }}</h1>
            <p>{{ __('ui.category_page_description') }}</p>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i data-lucide="plus"></i>
            {{ __('ui.add_category') }}
        </a>
    </div>

    <section class="content-card category-list-card">

        <div class="card-heading">
            <div>
                <h3>{{ __('ui.category_directory') }}</h3>
                <p>{{ __('ui.category_directory_description') }}</p>
            </div>

            <span class="card-tag">
                {{ $categories->total() }} {{ __('ui.category_count') }}
            </span>
        </div>

        <div class="category-table-wrapper">
            <table class="modern-table category-table">

                <thead>
                    <tr>
                        <th>{{ __('ui.number') }}</th>
                        <th>{{ __('ui.category_name') }}</th>
                        <th>{{ __('ui.description') }}</th>
                        <th>{{ __('ui.status') }}</th>
                        <th>{{ __('ui.actions') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($categories as $category)

                        <tr>
                            <td>
                                <span class="category-number">
                                    {{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}
                                </span>
                            </td>

                            <td>
                                <div class="category-identity">
                                    <div class="category-icon">
                                        <i data-lucide="folder"></i>
                                    </div>

                                    <div>
                                        <strong>{{ $category->nama_kategori }}</strong>
                                        <small>{{ __('ui.category_label') }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="category-description">
                                    {{ $category->deskripsi ?: __('ui.no_description') }}
                                </span>
                            </td>

                            <td>
                                @if ($category->status)
                                    <span class="product-status status-active">
                                        {{ __('ui.active') }}
                                    </span>
                                @else
                                    <span class="product-status status-inactive">
                                        {{ __('ui.inactive') }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="table-actions">

                                    <a href="{{ route('categories.show', $category->id) }}"
                                        class="btn btn-light btn-icon"
                                        title="{{ __('ui.detail') }}">
                                        <i data-lucide="eye"></i>
                                    </a>

                                    <a href="{{ route('categories.edit', $category->id) }}"
                                        class="btn btn-light btn-icon"
                                        title="{{ __('ui.edit') }}">
                                        <i data-lucide="pencil"></i>
                                    </a>

                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('{{ __('ui.confirm_delete_category') }}')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-light btn-icon category-delete-button"
                                            title="{{ __('ui.delete') }}">
                                            <i data-lucide="trash-2"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">

                                <div class="category-empty-state">
                                    <div class="category-empty-icon">
                                        <i data-lucide="folder-open"></i>
                                    </div>

                                    <h4>{{ __('ui.no_categories') }}</h4>

                                    <p>
                                        {{ __('ui.no_categories_description') }}
                                    </p>

                                    <a href="{{ route('categories.create') }}" class="btn btn-primary">
                                        <i data-lucide="plus"></i>
                                        {{ __('ui.add_first_category') }}
                                    </a>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        @if ($categories->hasPages())
            <div class="category-pagination">

                <span class="pagination-info">
                    {{ __('ui.showing') }}
                    {{ $categories->firstItem() }}–{{ $categories->lastItem() }}
                    {{ __('ui.of') }}
                    {{ $categories->total() }}
                    {{ __('ui.categories_lowercase') }}
                </span>

                {{ $categories->links() }}

            </div>
        @endif

    </section>

@endsection
