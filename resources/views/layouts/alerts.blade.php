<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
   
    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{{ session('error') }}",
            confirmButtonColor: '#d33',
        });
    @endif

    
    @if (session('auth_error'))
        Swal.fire({
            icon: 'warning',
            title: 'Authentication Required',
            text: "{{ session('auth_error') }}",
            confirmButtonColor: '#20c997',
            confirmButtonText: 'Okay'
        });
    @endif

   
    @if ($errors->any())
        let errorMessages = '';
        @foreach ($errors->all() as $error)
            errorMessages += '<li style="margin-bottom: 5px;">{{ $error }}</li>';
        @endforeach

        Swal.fire({
            icon: 'error',
            title: 'Submission Failed!',
            html: '<ul style="text-align: left; color: #dc3545; padding-left: 20px; margin: 0;">' + errorMessages + '</ul>',
            confirmButtonColor: '#20c997',
            confirmButtonText: 'Fix Errors'
        });
    @endif

    
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Awesome!',
            text: "{{ session('success') }}",
            confirmButtonColor: '#20c997',
            timer: 3000, 
            timerProgressBar: true
        });
    @endif

});
</script>