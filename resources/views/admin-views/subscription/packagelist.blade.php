@extends('layouts.back-end.app')

@section('title', translate('Package List'))

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Title -->
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{ asset('/public/assets/back-end/img/package.png') }}" width="20" alt="">
                {{ translate('Package List') }} <span class="badge badge-soft-dark radius-50 fz-12">{{ $packages->count() }}</span>
            </h2>
        </div>
        <!-- End Page Title -->

        <div class="row">
            <div class="col-sm-12 mb-3">
                <!-- Card -->
                <div class="card">
                    <!-- Header -->
                    <div class="px-3 py-4">
                        <div class="d-flex justify-content-between gap-10 flex-wrap align-items-center">
                            

                            <div class="d-flex justify-content-end gap-2">
                                
                                <a href="{{ route('admin.package.addpackage') }}" class="btn btn--primary text-nowrap">
                                    <i class="tio-add"></i>
                                    {{ translate('Add Package') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- End Header -->

                    <!-- Table -->
                    <div class="table-responsive datatable-custom">
                        <table class="table table-hover table-borderless table-thead-bordered table-align-middle card-table {{ Session::get('direction') === 'rtl' ? 'text-right' : 'text-left' }}">
                            <thead class="thead-light thead-50 text-capitalize table-nowrap">
                            <tr>
                                <th>{{ translate('SL') }}</th>
                                <th>{{ translate('Name') }}</th>
                                <th>{{ translate('Max Storage Size') }}</th>
                                <th>{{ translate('Annual Price') }}</th>
                                <th>{{ translate('Monthly Price') }}</th>
                                <th >{{ translate('Status') }}</th>
                                <th >{{ translate('Action') }}</th>
                            </tr>
                            </thead>

                            <tbody id="set-rows">
                            @forelse($packages as $key => $package)
                                <tr>
                                    <td>{{ $packages->firstItem() + $key }}</td>
                                    <td>{{ $package->name }}</td>
                                    <td>{{ $package->max_storage_size }} GB</td>
                                    <td>{{ $package->annual_price ? '$' . number_format($package->annual_price, 2) : 'N/A' }}</td>
                                    <td>{{ $package->monthly_price ? '$' . number_format($package->monthly_price, 2) : 'N/A' }}</td>
                                   <td class="text-center">
                                        @if($package->is_free == 1)
                                            <span>Free</span>
                                        @else
                                            <span>Paid</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center align-items-center gap-10">
                                            <a class="btn btn-outline--primary btn-sm edit"
                                               title="{{ translate('edit') }}"
                                               href="{{ route('admin.package.packageedit', [$package->id]) }}">
                                                <i class="tio-edit"></i></a>
                                            <a class="btn btn-outline-danger btn-sm delete" href="javascript:"
                                                onclick="confirmDelete('{{ route('admin.package.deletepackage', [$package->id]) }}')"
                                                title="{{ translate('delete') }}">
                                                    <i class="tio-delete"></i>
                                                </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">
                                        <div class="text-center p-4">
                                            <img class="mb-3 w-160" src="{{ asset('public/assets/back-end/svg/illustrations/sorry.svg') }}" alt="Image Description">
                                            <p class="mb-0">{{ translate('No package found') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive mt-4">
                        <div class="px-4 d-flex justify-content-lg-end">
                            <!-- Pagination -->
                            {!! $packages->links() !!}
                        </div>
                    </div>
                </div>
                <!-- End Card -->
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
function confirmDelete(url) {
        if (confirm('{{ translate('Want to remove this information?') }}')) {
            // Perform the delete request
            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ _method: 'DELETE' })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Handle success (e.g., redirect or refresh the page)
                    window.location.reload();
                } else {
                    // Handle failure
                    alert(data.message || 'Failed to delete the package.');
                }
            })
            .catch(error => {
                // Handle error
                console.error('Error:', error);
                alert('An error occurred while deleting the package.');
            });
        }
    }

    </script>
    @endpush


