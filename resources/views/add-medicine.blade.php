<!DOCTYPE html>
<html lang="en">
@include('header')

<body class="nav-md">
    @include('admin-sidebar')
    @include('admin-menufooter')
    </div>
    </div>

    @include('admin-topnav')

    <!-- page content -->
    <div class="right_col" role="main">
        <div class="">
            <div class="page-title">
                <div class="title_left">
                    <h4><i class="fa fa-medkit"></i> Add Medicine</h4>
                </div>
            </div>

            <div class="clearfix"></div>

            <div class="x_panel">
                <div class="x_title">
                    <h2>Medicine Information</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">

                    {{-- Alert Message --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul style="margin-bottom: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" method="POST" action="{{ url('add-medicine') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 col-sm-4">
                                <input type="text" class="form-control has-feedback-left" placeholder="Medicine Code" name="code" value="{{ old('code') }}">
                                <span class="fa fa-medkit form-control-feedback left" aria-hidden="true"></span>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <select class="form-control" name="category">
                                    <option>Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category['name'] }}" {{ old('category') == $category['name'] ? 'selected' : '' }}>
                                            {{ $category['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <select class="form-control" name="supplier">
                                    <option>Select Supplier</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier['name'] }}" {{ old('supplier') == $supplier['name'] ? 'selected' : '' }}>
                                            {{ $supplier['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div><br><br><br>

                            <div class="col-md-12 col-sm-12">
                                <input type="text" class="form-control has-feedback-left" placeholder="Medicine Name" name="name" value="{{ old('name') }}">
                                <span class="fa fa-medkit form-control-feedback left" aria-hidden="true"></span>
                            </div><br><br><br>

                            <div class="col-md-12 col-sm-12">
                                <textarea class="form-control" placeholder="Medicine Description" name="description">{{ old('description') }}</textarea>
                            </div><br><br><br><br>

                            <div class="col-md-4 col-sm-4">
                                <input type="text" class="form-control has-feedback-left" placeholder="Generic Name" name="genericName" value="{{ old('genericName') }}">
                                <span class="fa fa-medkit form-control-feedback left" aria-hidden="true"></span>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <input type="text" class="form-control has-feedback-left" placeholder="Purchase Price" name="purchasePrice" value="{{ old('purchasePrice') }}">
                                <span class="fa fa-dollar form-control-feedback left" aria-hidden="true"></span>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <input type="text" class="form-control has-feedback-left" placeholder="Retail Price" name="retailPrice" value="{{ old('retailPrice') }}">
                                <span class="fa fa-dollar form-control-feedback left" aria-hidden="true"></span>
                            </div><br><br><br>

                            <div class="col-md-4 col-sm-4">
                                <input type="text" class="form-control has-feedback-left" placeholder="Quantity" name="quantity" value="{{ old('quantity') }}">
                                <span class="fa fa-hourglass-o form-control-feedback left" aria-hidden="true"></span>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <input type="text" class="form-control has-feedback-left" placeholder="Unit" name="unit" value="{{ old('unit') }}">
                                <span class="fa fa-balance-scale form-control-feedback left" aria-hidden="true"></span>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <input type="date" class="form-control has-feedback-left" name="expiry" value="{{ old('expiry') }}">
                                <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
                            </div><br><br><br>
                            <br>

                            <div class="col-md-12 col-sm-12">
                                <a href="{{ route('medicine') }}" class="btn btn-primary" type="button">Cancel</a>
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    </div>
    </div>

    @include('footer')
</body>
</html>