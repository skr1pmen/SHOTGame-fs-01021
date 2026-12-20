<?php
?>

<div class="form_page">
    <a href="./" class="link"><i class="las la-arrow-left"></i>На главную</a>
    <div class="form_wrapper">
        <a href="./" class="logo">ShotGame</a>
        <form method="post" action="./registration" enctype="multipart/form-data">
            <div class="titles">
                <h3 class="title">Добро пожаловать!</h3>
            </div>
            <div class="upload_area" id="dropZone">
                <svg class="upload_icon" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="upload_text">
                    <span>Загрузите</span> или перенесите<br>изображение сюда
                </div>
                <input type="file" id="fileInput" name="avatar" accept="image/png, image/jpeg, image/jpg">
                <img id="preview" class="preview_image" alt="avatar">
            </div>
            <label>
                <span class="placeholder">Никнейм:</span>
                <input type="text" name="nickname" placeholder="@YourNickname">
            </label>
            <label>
                <span class="placeholder">Почта:</span>
                <input type="email" name="email" placeholder="example@mail.com">
            </label>
            <label>
                <span class="placeholder">Пароль:</span>
                <input type="password" name="password" placeholder="••••••••">
            </label>
            <label>
                <span class="placeholder">Повторите пароль:</span>
                <input type="password" name="passwordConfirm" placeholder="••••••••">
            </label>
            <span class="error"></span>
            <button class="btn active">Зарегистрироваться</button>
            <p>Уже есть аккаунт? <a href="./login">Войти</a></p>
        </form>
    </div>
</div>
<script>
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const preview = document.getElementById('preview');
    const uploadText = dropZone.querySelector('.upload_text');
    const uploadIcon = dropZone.querySelector('.upload_icon');

    dropZone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFile(e.target.files[0]);
        }
    });

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.add('dragover'), false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.remove('dragover'), false);
    });

    dropZone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
            handleFile(files[0]);
        }
    });

    function handleFile(file) {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.style.display = 'block';

            uploadText.style.display = 'none';
            uploadIcon.style.display = 'none';
            dropZone.style.border = 'none';
        };
    }
</script>
