@extends('layouts.back-end.app-seller')

@section('title', translate('add_new_customer'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Heading -->
        <div class="page-header pb-0 border-0 mb-3">
            <div class="flex-between row align-items-center mx-1">
                <div>
                    <h1 class="page-header-title">{{translate('add_new_customer')}}</h1>
                    <div>{{ translate('create_a_new_customer_account')}}.</div>
                </div>

                <div>
                    <a class="btn btn--secondary" href="{{route('seller.customer.list')}}">
                        <i class="tio-arrow-back mr-1"></i> {{translate('back_to_list')}}
                    </a>
                </div>
            </div>
        </div>

        <!-- Add Customer Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="tio-user-add mr-2"></i>
                    {{translate('customer_information')}}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('seller.customer.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="f_name" class="form-label">{{translate('first_name')}} <span class="text-danger">*</span></label>
                                <input type="text" name="f_name" id="f_name" class="form-control @error('f_name') is-invalid @enderror" 
                                       value="{{ old('f_name') }}" required>
                                @error('f_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="l_name" class="form-label">{{translate('last_name')}} <span class="text-danger">*</span></label>
                                <input type="text" name="l_name" id="l_name" class="form-control @error('l_name') is-invalid @enderror" 
                                       value="{{ old('l_name') }}" required>
                                @error('l_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email" class="form-label">{{translate('email')}} <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone" class="form-label">{{translate('phone')}} <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country" class="form-label">{{translate('country')}} <span class="text-danger">*</span></label>
                                <input type="text" name="country" id="country" class="form-control @error('country') is-invalid @enderror" 
                                       value="{{ old('country') }}" required>
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city" class="form-label">{{translate('city')}} <span class="text-danger">*</span></label>
                                <input type="text" name="city" id="city" class="form-control @error('city') is-invalid @enderror" 
                                       value="{{ old('city') }}" required>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="zip" class="form-label">{{translate('zip_code')}} <span class="text-danger">*</span></label>
                                <input type="text" name="zip" id="zip" class="form-control @error('zip') is-invalid @enderror" 
                                       value="{{ old('zip') }}" required>
                                @error('zip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="street_address" class="form-label">{{translate('street_address')}} <span class="text-danger">*</span></label>
                                <textarea name="street_address" id="street_address" rows="3" 
                                          class="form-control @error('street_address') is-invalid @enderror" required>{{ old('street_address') }}</textarea>
                                @error('street_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="alert alert-info">
                            <i class="tio-info mr-2"></i>
                            {{translate('customer_will_receive_default_password')}}: <strong>password</strong>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn--primary">
                            <i class="tio-save mr-1"></i> {{translate('save_customer')}}
                        </button>
                        <a href="{{ route('seller.customer.list') }}" class="btn btn--secondary ml-2">
                            <i class="tio-clear mr-1"></i> {{translate('cancel')}}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            // Form validation
            $('form').on('submit', function() {
                var isValid = true;
                
                // Check required fields
                $(this).find('[required]').each(function() {
                    if (!$(this).val()) {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });
                
                // Email validation
                var email = $('#email').val();
                if (email && !isValidEmail(email)) {
                    $('#email').addClass('is-invalid');
                    isValid = false;
                }
                
                return isValid;
            });
            
            function isValidEmail(email) {
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }
        });
    </script>
@endpush
