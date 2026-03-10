<h2>Apply Pass Slip</h2>

<form method="post" action="<?= base_url('pass-slip/submit') ?>">

Employee Name
<input type="text" name="employee_name" required><br><br>

Department
<input type="text" name="department"><br><br>

Date Submitted
<input type="date" name="date_submitted"><br><br>

Purpose
<input type="text" name="purpose"><br><br>

Reason
<textarea name="reason"></textarea><br><br>

Intended Departure
<input type="time" name="departure"><br><br>

Intended Return
<input type="time" name="return_time"><br><br>

<button type="submit">Submit Pass Slip</button>

</form>