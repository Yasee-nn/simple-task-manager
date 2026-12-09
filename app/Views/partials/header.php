<header>
    <h1>Hello <?= session()->get('name') ?>!</h1>
    <form action="/logout" method="POST">
        <?= csrf_field() ?>
        <button type="submit"> Logout</button>
    </form>

</header>