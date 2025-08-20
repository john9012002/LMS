function validateForm(form) {
    const inputs = form.querySelectorAll('input[required], select[required]');
    for (let input of inputs) {
        if (!input.value) {
            alert('Vui lòng điền đầy đủ các trường bắt buộc!');
            return false;
        }
    }
    return true;
}