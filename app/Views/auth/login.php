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
                                        <?= lang('Auth.loginTitle') ?>
                                    </h1>
                                </div>

                                <?= view('Myth\Auth\Views\_message_block') ?>

                                <form action="<?= url_to('login') ?>" method="post" class="user">
                                    <?= csrf_field() ?>

                                    <!-- EMAIL / USERNAME -->
                                    <div class="form-group">
                                        <input
                                            type="text"
                                            name="login"
                                            value="<?= old('login') ?>"
                                            class="form-control form-control-user <?= session('errors.login') ? 'is-invalid' : '' ?>"
                                            placeholder="<?= lang('Auth.emailOrUsername') ?>"
                                        >
                                    </div>

                                    <!-- PASSWORD -->
                                    <div class="form-group">
                                        <input
                                            type="password"
                                            name="password"
                                            class="form-control form-control-user <?= session('errors.password') ? 'is-invalid' : '' ?>"
                                            placeholder="<?= lang('Auth.password') ?>"
                                            autocomplete="off"
                                        >
                                    </div>

                                    <!-- REMEMBER ME -->
                                    <?php if ($config->allowRemembering) : ?>
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox small">
                                                <input
                                                    type="checkbox"
                                                    class="custom-control-input"
                                                    id="remember"
                                                    name="remember"
                                                    <?= old('remember') ? 'checked' : '' ?>
                                                >
                                                <label class="custom-control-label" for="remember">
                                                    <?= lang('Auth.rememberMe') ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        <?= lang('Auth.loginAction') ?>
                                    </button>
                                </form>

                                <hr>

                                <?php if ($config->activeResetter) : ?>
                                    <div class="text-center">
                                        <a class="small" href="<?= url_to('forgot') ?>">
                                            <?= lang('Auth.forgotYourPassword') ?>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <?php if ($config->allowRegistration) : ?>
                                    <div class="text-center">
                                        <a class="small" href="<?= url_to('register') ?>">
                                            <?= lang('Auth.needAnAccount') ?>
                                        </a>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>