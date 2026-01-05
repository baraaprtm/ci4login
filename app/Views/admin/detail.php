<?= $this->extend('templates/index'); ?>

<?= $this->section('page-content'); ?>

<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">User Detail</h1>

    <div class="row">
        <div class="col-lg-8">

            <div class="card mb-3" style="max-width: 540px;">
                <div class="row no-gutters">

                    <div class="col-md-4">
                        <img
                            src="<?= base_url('img/' . $user->user_image); ?>"
                            class="card-img"
                            alt="<?= esc($user->username); ?>"
                        >
                    </div>

                    <div class="col-md-8">
                        <div class="card-body p-0">

                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <h4 class="mb-0"><?= esc($user->username); ?></h4>
                                </li>

                                <?php if (!empty($user->fullname)) : ?>
                                    <li class="list-group-item">
                                        <?= esc($user->fullname); ?>
                                    </li>
                                <?php endif; ?>

                                <li class="list-group-item">
                                    <?= esc($user->email); ?>
                                </li>

                                <li class="list-group-item">
                                    <span class="badge badge-<?= ($user->role === 'admin') ? 'success' : 'warning'; ?>">
                                        <?= esc($user->role); ?>
                                    </span>
                                </li>

                                <li class="list-group-item">
                                    <small>
                                        <a href="<?= base_url('admin'); ?>">
                                            &laquo; Back to user list
                                        </a>
                                    </small>
                                </li>
                            </ul>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>
