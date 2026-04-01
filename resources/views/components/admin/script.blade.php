<script>
    function deleteConfirm() {
        window.livewire.emit('deleteConfirm')
    }

    window.addEventListener('modal-open', event => {

        $('#delete_confirm_modal').modal('show');

    });



    window.addEventListener('toastr', event => {
        alertMsg(event.detail[0].msg, event.detail[0].type);

    });

    function alertMsg($msg, $type) {
        
        switch ($type) {

            case 'success':

                toastr.success($msg);

                break;

            case 'info':

                toastr.info($msg);

                break;

            case 'warning':

                toastr.warning($msg);

                break;

            case 'error':

                toastr.error($msg);

                break;

        }

    }

    const SwalModal = (icon, title, html) => {

        Swal.fire({

            icon,

            title,

            html

        })

    }



    const SwalConfirm = (icon, title, html, confirmButtonText, method, params, callback) => {

        Swal.fire({

            icon,

            title,

            html,

            showCancelButton: true,

            confirmButtonColor: '#3085d6',

            cancelButtonColor: '#d33',

            confirmButtonText,

            reverseButtons: true,

        }).then(result => {

            if (result.value) {

                return Livewire.dispatch(method, params)

            }



            if (callback) {

                return Livewire.dispatch(callback)

            }

        })

    }



    document.addEventListener('DOMContentLoaded', () => {
        Livewire.on('swal:modal', data => {

            SwalModal(data[0].type, data[0].title, data[0].text)

        })



        Livewire.on('swal:confirm', data => {
            console.log('llslsl');
            SwalConfirm(data[0].type, data[0].title, data[0].text, data[0].confirmText, data[0].method,
                data[0].params, data[0].callback)

        })



    })
</script>
