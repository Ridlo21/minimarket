@extends('layout')
@section('konten')
    <div class="card-body">
        <form id="formLogin" data-parsley-validate>
            @csrf
            <div class="text-center">
                <a href="#"><img src="{{ asset('assets') }}/images/logo-dark.svg" alt="img" width="170" /></a>
            </div>
            <h4 class="text-center f-w-500 mt-4 mb-3">Login</h4>
            <div class="mb-3">
                <input type="email" class="form-control" name="email" id="floatingInput" placeholder="Email Address"
                    required />
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" name="password" id="floatingInput1" placeholder="Password"
                    required />
            </div>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary shadow px-sm-4">Login</button>
            </div>
        </form>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#formLogin').on('submit', function(e) {
                e.preventDefault();
                $(this).parsley().validate();
                let url = "{{ route('loginUser') }}";
                if ($(this).parsley().isValid()) {
                    $('#loader').css('display', 'flex');
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: $(this).serialize(),
                        success: function(response) {
                            if (response.status == 'success') {
                                $('#loader').css('display', 'none');
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: response.message,
                                }).then(() => {
                                    window.location.href = response.url;
                                });
                            } else {
                                $('#loader').css('display', 'none');
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: response.message,
                                });
                            }
                        },
                        error: function() {
                            $('#loader').css('display', 'none');
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Terjadi kesalahan pada server.',
                            });
                        }
                    });
                }
            });
        })
    </script>
@endpush
