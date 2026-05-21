<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('toast', (event) => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: event.type,
                title: event.message,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            })
        })
    })
</script>