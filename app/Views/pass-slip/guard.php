<h2>Guard Verification</h2>

<p><b>Employee:</b> <?= $pass['employee_name'] ?></p>
<p><b>Department:</b> <?= $pass['department'] ?></p>
<p><b>Status:</b> <?= $pass['status'] ?></p>

<?php if($pass['status'] == 'Pending'): ?>

<form method="post" action="<?= base_url('pass-slip/set-out/'.$pass['id']) ?>">
<button type="submit">Set Actual OUT</button>
</form>

<?php elseif($pass['status'] == 'Out'): ?>

<form method="post" action="<?= base_url('pass-slip/set-return/'.$pass['id']) ?>">
<button type="submit">Set Actual RETURN</button>
</form>

<?php else: ?>

<p>Employee already returned</p>

<?php endif; ?>