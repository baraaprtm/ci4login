<?= $this->extend('auth/templates/index') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg">
                            <div class="p-5">

                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">
                                        <?= lang('Auth.register') ?>
                                    </h1>
                                </div>

                                <?= view('Myth\Auth\Views\_message_block') ?>

                                <form action="<?= url_to('register') ?>" method="post" class="user">
                                    <?= csrf_field() ?>

                                    <!-- EMAIL -->
                                    <div class="form-group">
                                        <input
                                            type="email"
                                            name="email"
                                            value="<?= old('email') ?>"
                                            placeholder="<?= lang('Auth.email') ?>"
                                            class="form-control form-control-user <?= session('errors.email') ? 'is-invalid' : '' ?>"
                                        >
                                        <small class="form-text text-muted">
                                            <?= lang('Auth.weNeverShare') ?>
                                        </small>
                                    </div>

                                    <!-- USERNAME -->
                                    <div class="form-group">
                                        <input
                                            type="text"
                                            name="username"
                                            value="<?= old('username') ?>"
                                            placeholder="<?= lang('Auth.username') ?>"
                                            class="form-control form-control-user <?= session('errors.username') ? 'is-invalid' : '' ?>"
                                        >
                                    </div>

                                    <!-- PASSWORD -->
                                    <div class="form-group row">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <input
                                                type="password"
                                                name="password"
                                                placeholder="<?= lang('Auth.password') ?>"
                                                autocomplete="off"
                                                class="form-control form-control-user <?= session('errors.password') ? 'is-invalid' : '' ?>"
                                            >
                                        </div>

                                        <!-- CONFIRM PASSWORD -->
                                        <div class="col-md-6">
                                            <input
                                                type="password"
                                                name="pass_confirm"
                                                placeholder="<?= lang('Auth.repeatPassword') ?>"
                                                autocomplete="off"
                                                class="form-control form-control-user <?= session('errors.pass_confirm') ? 'is-invalid' : '' ?>"
                                            >
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        <?= lang('Auth.register') ?>
                                    </button>
                                </form>

                                <hr>

                                <div class="text-center">
                                    <p class="mb-0">
                                        <?= lang('Auth.alreadyRegistered') ?>
                                        <a class="small" href="<?= url_to('login') ?>">
                                            <?= lang('Auth.signIn') ?>
                                        </a>
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
