<script>
    function deleteConfirm(){

    window.livewire.emit('deleteConfirm')

    }

    window.addEventListener('modal-open', event  => {

$('#delete_confirm_modal').modal('show');

});





window.addEventListener('toastr', event  => {
    console.log('event');
    console.log(event.detail[0].type);
alertMsg(event.detail[0].msg,event.detail[0].type);

});



function alertMsg($msg,$type){
    console.log('type');
    switch($type){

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

        return  Livewire.dispatch(method, params)

    }



    if (callback) {

        return  Livewire.dispatch(callback)

    }

})

}

window.addEventListener('swal:confirm', data  => {
    console.log('event');
    console.log(data.detail[0].type);
    console.log(data);
    console.log(data.params);
    console.log(data.title);
    console.log(data.type);
    SwalConfirm(data.detail[0].type, data.detail[0].title, data.detail[0].text, data.detail[0].confirmText, data.detail[0].method, data.detail[0].params, data.detail[0].callback);

});

document.addEventListener('DOMContentLoaded', () => { 
    Livewire.on('swal:modal', data => {
    console.log('slats');
    console.log(data[0]);

    SwalModal(data[0].type, data[0].title, data[0].text)

})



/* Livewire.on('swal:confirm', data => {

    console.log('erororr');
    console.log(data);
    //SwalConfirm(data.type, data.title, data.text, data.confirmText, data.method, data.params, data.callback)

}) */



})
</script>
