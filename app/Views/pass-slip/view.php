<h2>Pass Slip Details</h2>

<p>Employee: <?= $pass['employee_name'] ?></p>
<p>Department: <?= $pass['department'] ?></p>
<p>Purpose: <?= $pass['purpose'] ?></p>
<p>Reason: <?= $pass['reason'] ?></p>

<p>Departure: <?= $pass['departure'] ?></p>
<p>Return: <?= $pass['return_time'] ?></p>

<p>Actual Out: <?= $pass['actual_out'] ?></p>
<p>Actual Return: <?= $pass['actual_return'] ?></p>

<img src="<?= base_url($pass['qr_code']) ?>" width="200">