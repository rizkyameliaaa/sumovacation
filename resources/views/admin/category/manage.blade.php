@extends('admin.layouts.layout')
@section('admin_page_tittle')
    Manage Category Page - Admin Panel
@endsection
@section('admin_layout')
<link href="{{asset('admin_asset/css/manage.css')}}" rel="stylesheet">

    <div class="row">
        <div class="col-12">
            <div class="card category-card">
				<div class="card-header">
					<h5 class="card-title mb-0">📋 Manage Categories</h5>
				</div>

                @if(session('message'))
                   <div class="alert alert-success">
                        ✅ {{ session('message') }}
                   </div> 
                @endif

				<div class="card-body p-0">
				    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th style="width: 80px;">#ID</th>
                                    <th>Category Name</th>
                                    <th style="width: 250px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $cat)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">{{$cat->id}}</span>
                                        </td>
                                        <td>
                                            <span class="category-badge">{{$cat->category_name}}</span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{route('show.cat', $cat->id)}}" class="btn-edit">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                    </svg>
                                                    Edit
                                                </a>
                                                <form action="{{route('delete.cat', $cat->id)}}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-delete">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <polyline points="3 6 5 6 21 6"></polyline>
                                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                            <line x1="10" y1="11" x2="10" y2="17"></line>
                                                            <line x1="14" y1="11" x2="14" y2="17"></line>
                                                        </svg>
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">
                                            <div class="empty-state">
                                                <i>📦</i>
                                                <h5>No Categories Found</h5>
                                                <p>Start by creating your first category</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
				</div>
			</div>
        </div>
    </div>
@endsection