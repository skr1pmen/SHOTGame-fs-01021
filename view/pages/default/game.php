<?php

?>
<section class="game_page container">
    <div class="game">
        <h1 class="title"></h1>
        <div class="rating">
            <div class="stars">


                        <i class="las la-star"></i>

                        <i class="lar la-star"></i>



            </div>
        </div>

        <p class="description"></p>
    </div>
    <div class="info">
        <div class="tags">

                <a href="./?c=" class="tag"></a>

        </div>


                <a href="./addLibrary?game_id=" class="btn active">Добавить к себе</a>

                <span class="btn">Уже в библиотеке</span>


            <a href="./login" class="btn">Авторизуйтесь для добавления</a>

        <ul>
            <li>
                <span>Издатель</span>
                <span><a href="./publisher?id="></a></span>
            </li>
            <li>
                <span>Дата релиза</span>
                <span></span>
            </li>
            <li>
                <span>Версия</span>
                <span></span>
            </li>
        </ul>
    </div>

    <section class="comments">

            <form method="post" class="comment_form">
                <textarea placeholder="Ввш комментарий или отзыв" required></textarea>
                <div class="form_footer">
                    <div class="star_input" id="starInput">
                        <span data-value="1"><i class="las la-star"></i></span>
                        <span data-value="2"><i class="las la-star"></i></span>
                        <span data-value="3"><i class="las la-star"></i></span>
                        <span data-value="4"><i class="las la-star"></i></span>
                        <span data-value="5"><i class="las la-star"></i></span>
                    </div>
                    <label hidden="">
                        <input type="number" id="rating" name="rating" required>
                    </label>
                    <button type="submit" class="btn active">Отправить</button>
                </div>
            </form>

        <div class="comments_section">


                    <article class="comment">

                        <div class="comment_content">
                            <div class="comment_header">
                                <span class="username"></span>
                                <span class="rating">
                                    <span></span>
                                    /5
                                </span>
                                <p class="date"></p>
                            </div>
                            <div class="text"></div>
                        </div>
                    </article>


                <div class="empty_comments">
                    Комментариев пока нет
                </div>

        </div>
    </section>
</section>

<script>
    const starInput = document.getElementById('starInput');
    const rating = document.getElementById('rating');
    if (starInput) {
        const stars = starInput.querySelectorAll('span');
        let current = 0;

        function paint(n) {
            stars.forEach(function (s, i) {
                s.classList.toggle('on', i < n);
            });
        }

        stars.forEach(function (s) {
            s.addEventListener('mouseenter', function () {
                paint(parseInt(s.dataset.value, 10));
            });
            s.addEventListener('click', function () {
                current = parseInt(s.dataset.value, 10);
                rating.value = current;
                paint(current);
            });
        });

        starInput.addEventListener('mouseleave', function () {
            paint(current);
        });
    }
</script>
