@extends('layouts.frontend')
@section('title','Customer Dashboard')
@section('content')
<div class="page-title page-portfolio-details  ">
    <div class="rellax" data-rellax-speed="5">
        <img src="{{ asset('frontend') }}/assets/images/width-bg-1.jpg" alt="">
    </div>
    <div class="content-wrap">
        <div class="tf-container w-1290">
            <div class="row">
                <div class="col-lg-12">
                    <div class="content text-center">
                        <h1 class="title">
                            My Account
                        </h1>
                        <div class="icon-img">
                            <img src="{{ asset('frontend') }}/assets/images/item/line-throw-title.png" alt="">
                        </div>
                        <div class="breadcrumb d-flex justify-content-center">
                            <a href="#">Home</a>
                            <div class="icon">
                                <i class="icon-arrow-right1"></i>
                            </div>
                            <a href="#">Customer Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<section class="s-blog-post has-img-item py-5">
    <div class="s-img-item item-1">
        <img src="{{ asset('frontend') }}/assets/images/page-title-top2.png" alt="">
    </div>
    <div class="tf-container w-1290">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .account-container {
      max-width: 1200px;
      margin: 3rem auto;
    }
    .sidebar {
      background-color: #fff;
      border-radius: 1rem;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
      padding: 1.5rem;
    }
    .sidebar h5 {
      font-weight: 600;
      margin-top: 1rem;
    }
    .sidebar a {
      display: block;
      padding: 0.5rem 0;
      color: #333;
      text-decoration: none;
      font-size: 14px;
    }
    .sidebar a:hover {
      color: #007bff;
    }
    .dashboard-content {
      background-color: #fff;
      border-radius: 1rem;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
      padding: 2rem;
    }
    .stat-box {
      border-radius: 0.5rem;
      padding: 1rem;
      color: white;
    }
    .stat-title {
      font-size: 14px;
    }
    .order-table th, .order-table td {
      font-size: 14px;
      vertical-align: middle;
    }
    .review-box {
      font-size: 14px;
    }
    .review-box h6 {
      font-weight: 600;
      font-size: 15px;
    }
    .review-box .stars {
      color: #ffc107;
    }
  </style>

  <div class="">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-lg-3">
        <div class="sidebar">
            <div class="text-center">
                <img src="https://i.pravatar.cc/100?img=1" alt="Profile" class="rounded-circle py-4" width="100">
                <h5>Mr. Ariful Islam</h5>
                <p class="text-muted small">arifulislam@gmail.com</p>
            </div>

          <hr>
          <h6 class="text-uppercase text-muted">Dashboard</h6>
          <a href="#">Overview</a>
          <a href="#">Order</a>
          <a href="#">Download</a>
          <a href="#">Return Policy</a>
          <hr>
          <h6 class="text-uppercase text-muted">Account Settings</h6>
          <a href="#">Personal Info</a>
          <a href="#">Address</a>
          <a href="#">Wishlist</a>
          <a href="#">Reviews</a>
          <a href="#">Change Password</a>
          <a href="#">Logout</a>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-lg-9">
        <div class="dashboard-content">
          <h4 class="mb-4">My Account</h4>
          <div class="row g-3 mb-4">
            <div class="col-sm-4">
              <div class="stat-box bg-success text-white text-center">
                <h5>471</h5>
                <p class="stat-title">Total Order</p>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-box bg-primary text-white text-center">
                <h5>56</h5>
                <p class="stat-title">Completed Order</p>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-box bg-warning text-white text-center">
                <h5>28</h5>
                <p class="stat-title">Pending Order</p>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-box bg-danger text-white text-center">
                <h5>12</h5>
                <p class="stat-title">Canceled Order</p>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-box bg-purple text-white text-center" style="background-color: #a569bd;">
                <h5>48</h5>
                <p class="stat-title">Total Wishlist</p>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-box bg-secondary text-white text-center">
                <h5>26</h5>
                <p class="stat-title">Total Reviews</p>
              </div>
            </div>
          </div>

          <!-- Recent Orders and Reviews -->
          <div class="row">
            <div class="col-md-12">
              <h6 class="mb-3">Your Recent Order</h6>
              <table class="table table-bordered order-table">
                <thead>
                  <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Amount</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>#75HJFDY04</td>
                    <td>July 16, 2023</td>
                    <td class="text-success">Completed</td>
                    <td>$200</td>
                    <td><a href="#">View</a> | <a href="#">Review</a></td>
                  </tr>
                  <tr>
                    <td>#75HJF6WR</td>
                    <td>June 23, 2023</td>
                    <td class="text-primary">Active</td>
                    <td>$60</td>
                    <td><a href="#">View</a> | <a href="#">Cancel</a></td>
                  </tr>
                  <tr>
                    <td>#75HJF437G</td>
                    <td>Aug 18, 2023</td>
                    <td class="text-success">Completed</td>
                    <td>$180</td>
                    <td><a href="#">View</a> | <a href="#">Review</a></td>
                  </tr>
                  <tr>
                    <td>#75HJF5FKI</td>
                    <td>June 22, 2023</td>
                    <td class="text-success">Completed</td>
                    <td>$140</td>
                    <td><a href="#">View</a> | <a href="#">Review</a></td>
                  </tr>
                  <tr>
                    <td>#75HJF4707</td>
                    <td>Jan 12, 2023</td>
                    <td class="text-danger">Canceled</td>
                    <td>$80</td>
                    <td><a href="#">View</a></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

    </div>

</section>
@endsection
