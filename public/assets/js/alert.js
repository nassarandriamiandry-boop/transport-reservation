const confirmDeletePost = (id) => {
    swal.fire({
        title: "Are you sure?",
        texte: "You won't be able to revert this!",
        icon: "warning",
        ShowCancelButton: "true",
        confirmButtonColor: "#3085d6",
        cancelButtoncolor: "#d33",
        confirmButtonText: "yes, delete it!"
    }) .then((result) => {
        if(result.isConfirmed) {
            document.getElementById('form-delet-${id}').submit();
        }
    });
}
