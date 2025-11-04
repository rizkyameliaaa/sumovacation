<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Responsive Admin &amp; Dashboard Template based on Bootstrap 5">
	<meta name="author" content="AdminKit">
	<meta name="keywords" content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="img/icons/icon-48x48.png" />

	<link rel="canonical" href="https://demo-basic.adminkit.io/pages-blank.html" />

	<title>@yield('admin_page_tittle')</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

	<link href="{{asset('admin_asset/css/app.css')}}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	@livewireStyles
</head>

<body>
	<div class="wrapper">
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand" href="index.html">
					<span class="align-middle">AdminKit</span>
				</a>

				<ul class="sidebar-nav">
					<li class="sidebar-header">
						Main
					</li>

					<li class="sidebar-item {{request()->routeIs('admin')?'active':''}}">
						<a class="sidebar-link" href="{{route('admin')}}">
							<i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
						</a>
					</li>

					<li class="sidebar-header">
						Kategori
					</li>

					<li class="sidebar-item {{request()->routeIs('category.create')?'active':''}}">
						<a class="sidebar-link" href="{{route('category.create')}}">
							<i class="align-middle" data-feather="plus"></i> <span class="align-middle">Create</span>
						</a>
					</li>

					<li class="sidebar-item {{request()->routeIs('category.manage')?'active':''}}">
						<a class="sidebar-link" href="{{route('category.manage')}}">
							<i class="align-middle" data-feather="list"></i> <span class="align-middle">Manage</span>
						</a>
					</li>

					<li class="sidebar-header">
						Produk
					</li>

					<li class="sidebar-item {{request()->routeIs('product.create')?'active':''}}">
						<a class="sidebar-link" href="{{route('product.create')}}">
							<i class="align-middle" data-feather="plus"></i> <span class="align-middle">Create</span>
						</a>
					</li>

					<li class="sidebar-item {{request()->routeIs('product.manage')?'active':''}}">
						<a class="sidebar-link" href="{{route('product.manage')}}">
							<i class="align-middle" data-feather="list"></i> <span class="align-middle">Manage</span>
						</a>
					</li>

					<li class="sidebar-item {{request()->routeIs('product.review.manage')?'active':''}}">
						<a class="sidebar-link" href="{{route('product.review.manage')}}">
							<i class="align-middle" data-feather="star"></i> <span class="align-middle">Review</span>
						</a>
					</li>

					<li class="sidebar-header">
						Attribute
					</li>

					<li class="sidebar-item {{request()->routeIs('product_attribute.create')?'active':''}}">
						<a class="sidebar-link" href="{{route('product_attribute.create')}}">
							<i class="align-middle" data-feather="plus"></i> <span class="align-middle">Create</span>
						</a>
					</li>

					<li class="sidebar-item {{request()->routeIs('product_attribute.manage')?'active':''}}">
						<a class="sidebar-link" href="{{route('product_attribute.manage')}}">
							<i class="align-middle" data-feather="list"></i> <span class="align-middle">Manage</span>
						</a>
					</li>

					<li class="sidebar-header">
						History
					</li>

					<li class="sidebar-item {{request()->routeIs('admin.cart.history')?'active':''}}">
						<a class="sidebar-link" href="{{route('admin.cart.history')}}">
							<i class="align-middle" data-feather="shopping-cart"></i> <span class="align-middle">Cart</span>
						</a>
					</li>

					<li class="sidebar-item {{request()->routeIs('admin.order.history')?'active':''}}">
						<a class="sidebar-link" href="{{route('admin.order.history')}}">
							<i class="align-middle" data-feather="package"></i> <span class="align-middle">Order</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="pages-profile.html">
							<i class="align-middle" data-feather="user"></i> <span class="align-middle">Profile</span>
						</a>
					</li>

					<li class="sidebar-item {{request()->routeIs('admin.settings')?'active':''}}">
						<a class="sidebar-link" href="{{route('admin.settings')}}">
							<i class="align-middle" data-feather="settings"></i> <span class="align-middle">Setting</span>
						</a>
					</li>

				</ul>
			</div>
		</nav>

		<div class="main">
			<nav class="navbar navbar-expand navbar-light navbar-bg">
				<a class="sidebar-toggle js-sidebar-toggle">
					<i class="hamburger align-self-center"></i>
				</a>

				<div class="navbar-collapse collapse">
					<ul class="navbar-nav navbar-align">
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle" href="#" id="alertsDropdown" data-bs-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="bell"></i>
									<span class="indicator">4</span>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="alertsDropdown">
								<div class="dropdown-menu-header">
									4 New Notifications
								</div>
								<div class="list-group">
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<i class="text-danger" data-feather="alert-circle"></i>
											</div>
											<div class="col-10">
												<div class="text-dark">Update completed</div>
												<div class="text-muted small mt-1">Restart server 12 to complete the update.</div>
												<div class="text-muted small mt-1">30m ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<i class="text-warning" data-feather="bell"></i>
											</div>
											<div class="col-10">
												<div class="text-dark">Lorem ipsum</div>
												<div class="text-muted small mt-1">Aliquam ex eros, imperdiet vulputate hendrerit et.</div>
												<div class="text-muted small mt-1">2h ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<i class="text-primary" data-feather="home"></i>
											</div>
											<div class="col-10">
												<div class="text-dark">Login from 192.186.1.8</div>
												<div class="text-muted small mt-1">5h ago</div>
											</div>
										</div>
									</a>
								</div>
								<div class="dropdown-menu-footer">
									<a href="#" class="text-muted">Show all notifications</a>
								</div>
							</div>
						</li>
					
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle" href="#" data-bs-toggle="dropdown">
								<div class="user-avatar-circle">
									<span class="user-initials">{{ strtoupper(substr(Auth::user()->name ?? 'Admin', 0, 2)) }}</span>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-end">
								<div class="dropdown-header">
									<div class="d-flex align-items-center">
										<div class="user-avatar-circle me-2">
											<span class="user-initials">{{ strtoupper(substr(Auth::user()->name ?? 'Admin', 0, 2)) }}</span>
										</div>
										<div>
											<div class="fw-bold">{{ Auth::user()->name ?? 'Admin User' }}</div>
											<div class="small text-muted">{{ Auth::user()->email ?? 'admin@example.com' }}</div>
										</div>
									</div>
								</div>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="pages-profile.html"><i class="align-middle me-1" data-feather="user"></i> Profile</a>
								<a class="dropdown-item" href="#"><i class="align-middle me-1" data-feather="pie-chart"></i> Analytics</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="index.html"><i class="align-middle me-1" data-feather="settings"></i> Settings & Privacy</a>
								<a class="dropdown-item" href="#"><i class="align-middle me-1" data-feather="help-circle"></i> Help Center</a>
								<div class="dropdown-divider"></div>
								<form method="POST" action="{{ route('logout') }}">
									@csrf
									<button type="submit" class="dropdown-item">
										<i class="align-middle me-1" data-feather="log-out"></i> Logout
									</button>
								</form>
							</div>
						</li>
					</ul>
				</div>
			</nav>

			<main class="content">
				<div class="container-fluid p-0">

					@yield('admin_layout')

				</div>
			</main>

			<footer class="footer">
				<div class="container-fluid">
					<div class="row text-muted">
						<div class="col-6 text-start">
							<p class="mb-0">
								<a class="text-muted" href="https://adminkit.io/" target="_blank"><strong>Sumovacation Tour</strong></a> &copy;
							</p>
						</div>
				
					</div>
				</div>
			</footer>
		</div>
	</div>

	<script src="{{asset('admin_asset/js/app.js')}}"></script>
	@livewireScripts

</body>

</html>