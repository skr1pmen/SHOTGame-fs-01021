<?php

?>
<section class="profile_page container">
    <div class="banner_block">
        <div class="user_data">
            <div class="avatar_wrapper">

            </div>
            <div class="info">
                <h2 class="name"></h2>
                <p class="created_at"><i class="las la-calendar"></i> На сайте с </p>
            </div>
        </div>
        <div class="stats">
            <div class="stat">
                <h3 class="count"></h3>
                <span class="subtitle">Игр в библиотеке</span>
            </div>
            <div class="stat">
                <h3 class="count"></h3>
                <span class="subtitle">Комментариев</span>
            </div>
            <div class="stat">
                <h3 class="count">0</h3>
                <span class="subtitle">Тем на форуме</span>
            </div>
        </div>
    </div>
    <div class="data">
        <div class="last_games">
            <h2 class="title"><i class="las la-gamepad"></i>Последние игры</h2>

                <div class="empty_game_list">
                    <p>Пока что тут пусто...</p>
                </div>

                <div class="user_game_list">

                        <a href="/game?game_id=" class="game">
                            <span class="img_wrapper">

                            </span>
                            <p class="name"></p>
                        </a>

                </div>

        </div>

            <div class="user_edit">
            <h2 class="title"><i class="las la-cog"></i>Редактировать профиль</h2>

            <form method="post" enctype="multipart/form-data">
                <div class="upload_area" id="dropZone">
                    <svg class="upload_icon" viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div class="upload_text">
                        <span>Загрузите</span> или перенесите<br>изображение
                    </div>
                    <input type="file" id="fileInput" name="avatar" accept="image/png, image/jpeg, image/jpg">
                    <img src="./assets/static/users/.jpg" id="preview" class="preview_image" alt=" ">
                </div>
                <label>
                    <span class="placeholder">Старый пароль:</span>
                    <input type="password" name="passwordOld" placeholder="••••••••">
                </label>
                <label>
                    <span class="placeholder">Пароль:</span>
                    <input type="password" name="password" placeholder="••••••••">
                </label>
                <label>
                    <span class="placeholder">Повторите пароль:</span>
                    <input type="password" name="passwordConfirm" placeholder="••••••••">
                </label>
                <span class="error ">

                </span>
                <span class="ok ">\
                </span>
                <button class="btn active"><i class="las la-save"></i>Сохранить изменения</button>
            </form>
        </div>
    </div>
</section>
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