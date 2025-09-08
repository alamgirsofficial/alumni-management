<!--sidebar wrapper -->
<div class="sidebar-wrapper" data-simplebar="true">
	<div class="sidebar-header">
		<div>
			<img src="{{asset('assets/images/logo.png')}}" class="logo-icon" alt="logo icon">
		</div>
		<div>
			<h4 class="logo-text">FORUM</h4>
		</div>
		<div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
		</div>
	</div>
	<!--navigation-->
	<ul class="metismenu" id="menu">
		<!-- Dashboard  -->
		<li>
			<a href="{{route('dashboard')}}" class="">
				<div class="parent-icon"><i class='bx bx-home-alt'></i>
				</div>
				<div class="menu-title">Dashboard</div>
			</a>
		</li>
		<!-- Blog  -->
		<li>
			<a href="#" class="has-arrow">
				<div class="parent-icon"><i class="bx bx-category"></i></div>
				<div class="menu-title">Blogs</div>
			</a>
			<ul>
				<li>
					<a href="{{route('blogs.index')}}"><i class='bx bx-minus'></i>All Blog</a>
				</li>

				<li>
					<a href="{{route('blogs.create')}}"><i class='bx bx-minus'></i>Create Blog</a>
				</li>

			</ul>
		</li>
		<!-- Events  -->
		<li>
			<a href="javascript:;" class="has-arrow">
				<div class="parent-icon"><i class="bx bx-category"></i></div>
				<div class="menu-title">Events</div>
			</a>
			<ul>
				<li>
					<a href="{{route('events.index')}}"><i class='bx bx-minus'></i>All Events</a>
				</li>
				<li>
					<a href="#"><i class='bx bx-minus'></i>Event Registration</a>
				</li>
				<li>
					<a href="#"><i class='bx bx-minus'></i>Create Events</a>
				</li>

			</ul>
		</li>

		<!-- Alumni Member -->
		<li>
			<a href="{{route('users.index')}}">
				<div class="parent-icon"><i class="bx bx-user"></i>
				</div>
				<div class="menu-title"> Alumni </div>
			</a>
		</li>
		<!-- Transaction list  -->
		<li>
			<a href="#">
				<div class="parent-icon"><i class="bx bx-user"></i>
				</div>
				<div class="menu-title"> Transaction List</div>
			</a>
		</li>
		<!-- Executive team  -->
		<li>
			<a href="#">
				<div class="parent-icon"><i class="bx bx-grid-alt"></i>
				</div>
				<div class="menu-title"> Executive Team</div>
			</a>
		</li>
		<!-- Notice board  -->
		<li>
			<a class="has-arrow" href="javascript:;">
				<div class="parent-icon"><i class="bx bx-card"></i>
				</div>
				<div class="menu-title"> Notice</div>
			</a>
		</li>
		<!-- profile  -->
		<li>
			<a href="{{route('profile.index')}}">
				<div class="parent-icon"><i class="bx bx-user"></i>
				</div>
				<div class="menu-title"> Profile</div>
			</a>
		</li>


		<!-- Admin menu item only for admin  -->

		<li class="menu-label">ADMIN MENU</li>

		<!-- about us edit form -->
		<li>
			<a href="{{route('about.edit')}}">
				<div class="parent-icon"><i class="bx bx-user"></i>
				</div>
				<div class="menu-title"> About Us </div>
			</a>
		</li>
		<!-- contact message show  -->
		<li>
			<a href="{{route('contact.messages')}}">
				<div class="parent-icon"><i class="bx bx-user"></i>
				</div>
				<div class="menu-title"> Message List </div>
			</a>
		</li>
		<li>
			<a href="javascript:;" class="has-arrow">
				<div class="parent-icon"><i class='bx bx-cart'></i>
				</div>
				<div class="menu-title">Manage Alumni</div>
			</a>
			<ul>
				<li>
					<a href="#"><i class='bx bx-minus'></i>Add New</a>
				</li>
				<li>
					<a href="#"><i class='bx bx-minus'></i>All List</a>
				</li>
				<li>
					<a href="#"><i class='bx bx-minus'></i>Pending List</a>
				</li>
			</ul>
		</li>
		<!-- Role & Permission  -->
		<li>
			<a href="javascript:;" class="has-arrow">
				<div class="parent-icon"><i class='bx bx-cart'></i>
				</div>
				<div class="menu-title">Role and Permission</div>
			</a>
			<ul>
				<li>
					<a href="#"><i class='bx bx-minus'></i>All Roles</a>
				</li>

				<li>
					<a href="#"><i class='bx bx-minus'></i>Create Role</a>
				</li>
			</ul>
		</li>
		<li>
			<a href="#">
				<div class="parent-icon"><i class="bx bx-card"></i>
				</div>
				<div class="menu-title"> Website Settings</div>
			</a>
		</li>

	</ul>
	<!--end navigation-->
</div>
<!--end sidebar wrapper -->