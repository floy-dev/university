<?php
    session_start();

    ini_set('display_errors', '1');
    error_reporting(E_ERROR);

    if ($_SESSION['email'] !== null){
        $email = $_SESSION['email'];
        $name = $_SESSION['name'];
    }

    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $message = htmlspecialchars(trim($_POST['message']), ENT_QUOTES, 'UTF-8');

        $isValid = true;
        if (mb_strlen($message) < 2 || mb_strlen($message) > 1000) {
            $errors['message'] = 'Сообщение некорректное';
            $isValid = false;
        }

        if ($isValid) {
            $to = 'svoy-hod@mail.ru';
            $subject = 'Свой ход - Новое сообщение';
            $mailMessage = sprintf('Пользователь: `%s`, email: `%s`, оставил следующее сообщение: %s', $name, $email, $message);
            $headers = 'From: svoy-hod@mail.ru' . "\r\n" . 'X-Mailer: PHP/' . phpversion();

            try {
                /** @var PDO $connection */
                require_once(__DIR__ . "/src/service/database.php");

                $statement = $connection->prepare('INSERT INTO emails (user_id, message) VALUES (:user_id, :message)');

                $statement->execute([
                    'user_id' => $_SESSION['user_id'],
                    'message' => $message
                ]);

                mail($to, $subject, $mailMessage, $headers);

                $response['message'] = 'Сообщение отправлено успешно';
            }
            catch (Exception $e) {
                var_dump($e);
                $errors['message'] = 'Ошибка отправки сообщения';
            }
        }
    }

?>

<!doctype html>
<html lang="en">

<?php $pageKey = "contacts"; require_once(__DIR__ . '/templates/head.php'); ?>

<body>

    <?php require_once 'templates/header.php' ?>
    <main>
        <div class="games-about column">
            <p class="games__top">ОСТАЁМСЯ НА СВЯЗИ</p>
            <p class="games__title">Приходите играть</p>
            <p class="games__description">Поможем выбрать встречу, найти компанию и ответим на ваши вопросы</p>
        </div>

        <div class="contacts row">
            <div class="contacts-left column">
                <div class="contacts-about-us column">
                    <p class="contacts-about-us__title">Клуб «Свой ход»</p>
                    <p class="contacts-about-us__label">Адрес клуба</p>
                    <p class="contacts-about-us__data">Славянская ул., 15</p>
                    <p class="contacts-about-us__label">Электронная почта</p>
                    <p class="contacts-about-us__data">svoy-hod@mail.ru</p>
                    <p class="contacts-about-us__label">Часы работы</p>
                    <p class="contacts-about-us__data">14:00 - 23:00</p>
                </div>
                <div class="contacts-qa column">
                    <p class="contacts-qa__label">Можно прийти одному?</p>
                    <p class="contacts-qa__data">Да, ведущий поможет найти компанию и подходящую игру</p>
                    <p class="contacts-qa__label">Нужно ли знать правила?</p>
                    <p class="contacts-qa__data">Нет, мы объясним всё перед началом партии</p>
                </div>
            </div>
            <div class="contacts-right column">
                <p class="basic-form__title">Напишите нам</p>
                <p class="basic-form__description">Оставьте сообщение — мы ответим на ваш email</p>
                <form class="basic-form column" method="post" action="contacts.php">
                    <div class="column">
                        <label class="basic-form__label" for="name">Представьтесь</label>
                        <input class="basic-form__input" name="name" id="name" placeholder="Ваше имя" disabled
                            <?php
                                if (!empty($name)) {
                                    echo 'value="' . $name . '"';
                                }
                            ?>
                        >
                        <?php
                            echo !empty($errors['name'])
                                ? '<p class="basic-form__error">' . $errors['name'] . '</p>'
                                : '';
                        ?>
                    </div>
                    <div class="column">
                        <label class="basic-form__label" for="email">Ваш E-mail</label>
                        <input class="basic-form__input" name="email" id="email" placeholder="name@example.com" disabled
                            <?php
                                if (!empty($email)) {
                                    echo 'value="' . $email . '"';
                                }
                            ?>
                        >
                        <?php
                            echo !empty($errors['email'])
                                    ? '<p class="basic-form__error">' . $errors['email'] . '</p>'
                                    : '';
                        ?>
                    </div>
                    <div class="column">
                        <label class="basic-form__label" for="message">Текст сообщения</label>
                        <input class="basic-form__input" name="message" id="message" placeholder="Что вы хотели бы узнать?"
                            <?php
                                if (!empty($message)) {
                                    echo 'value="' . $message . '"';
                                }
                            ?>
                        >
                        <?php
                            echo !empty($errors['message'])
                                    ? '<p class="basic-form__error">' . $errors['message'] . '</p>'
                                    : '';
                        ?>
                    </div>

                    <?php
                    echo !empty($response['message'])
                            ? '<p class="basic-form__success">' . $response['message'] . '</p>'
                            : '';
                    ?>

                    <?php if($_SESSION['email']): ?>
                        <button class="button-green" type="submit">Отправить сообщение</button>
                    <?php else: ?>
                        <p class="contacts-qa__label">Для отправки сообщения, зарегистрируйтесь на сайте</p>
                    <?php endif ?>
                    <p class="basic-form__hint">Все поля обязательны для заполнения</p>
                </form>
            </div>
        </div>
    </main>

    <?php require_once 'templates/footer.php' ?>

    <script type="module" src="/src/js/script.js"></script>
</body>
</html>
