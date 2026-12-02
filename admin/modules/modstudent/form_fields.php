<?php
$studentRecord = isset($studentRecord) ? $studentRecord : null;

function student_field_value($record, $field, $default = '') {
	if ($record && isset($record->$field) && $record->$field !== '') {
		return htmlspecialchars($record->$field);
	}
	return htmlspecialchars($default);
}

function student_option_selected($record, $field, $value) {
	if ($record && isset($record->$field) && $record->$field === $value) {
		return ' selected';
	}
	return '';
}
?>

<div class="form-group">
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="FNAME">First Name:</label>
    <div class="col-md-8">
      <input class="form-control input-sm" id="FNAME" name="FNAME" placeholder="First Name" type="text" value="<?php echo student_field_value($studentRecord, 'Fname'); ?>" required>
    </div>
  </div>
</div>

<div class="form-group">
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="LNAME">Last Name:</label>
    <div class="col-md-8">
      <input class="form-control input-sm" id="LNAME" name="LNAME" placeholder="Last Name" type="text" value="<?php echo student_field_value($studentRecord, 'Lname'); ?>" required>
    </div>
  </div>
</div>

<div class="form-group">
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="REGISTERNO">Register No:</label>
    <div class="col-md-8">
      <input class="form-control input-sm" id="REGISTERNO" name="REGISTERNO" placeholder="e.g. 22IT001" type="text" value="<?php echo student_field_value($studentRecord, 'RegisterNo'); ?>" required>
    </div>
  </div>
</div>

<div class="form-group">
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="DEPARTMENT">Department:</label>
    <div class="col-md-8">
      <select class="form-control input-sm" name="DEPARTMENT" id="DEPARTMENT" required>
        <option value="">Select department</option>
        <option value="IT"<?php echo student_option_selected($studentRecord, 'Department', 'IT'); ?>>Information Technology</option>
        <option value="CSE"<?php echo student_option_selected($studentRecord, 'Department', 'CSE'); ?>>Computer Science</option>
        <option value="ECE"<?php echo student_option_selected($studentRecord, 'Department', 'ECE'); ?>>Electronics &amp; Communication</option>
        <option value="EEE"<?php echo student_option_selected($studentRecord, 'Department', 'EEE'); ?>>Electrical &amp; Electronics</option>
        <option value="MECH"<?php echo student_option_selected($studentRecord, 'Department', 'MECH'); ?>>Mechanical</option>
        <option value="CIVIL"<?php echo student_option_selected($studentRecord, 'Department', 'CIVIL'); ?>>Civil</option>
        <option value="Other"<?php echo student_option_selected($studentRecord, 'Department', 'Other'); ?>>Other</option>
      </select>
    </div>
  </div>
</div>

<div class="form-group">
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="YEARLEVEL">Year:</label>
    <div class="col-md-8">
      <select class="form-control input-sm" name="YEARLEVEL" id="YEARLEVEL" required>
        <option value="">Select year</option>
        <option value="I Year"<?php echo student_option_selected($studentRecord, 'YearLevel', 'I Year'); ?>>I Year</option>
        <option value="II Year"<?php echo student_option_selected($studentRecord, 'YearLevel', 'II Year'); ?>>II Year</option>
        <option value="III Year"<?php echo student_option_selected($studentRecord, 'YearLevel', 'III Year'); ?>>III Year</option>
        <option value="IV Year"<?php echo student_option_selected($studentRecord, 'YearLevel', 'IV Year'); ?>>IV Year</option>
      </select>
    </div>
  </div>
</div>

<div class="form-group">
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="ADDRESS">Address:</label>
    <div class="col-md-8">
      <input class="form-control input-sm" id="ADDRESS" name="ADDRESS" placeholder="Address" type="text" value="<?php echo student_field_value($studentRecord, 'Address'); ?>" required>
    </div>
  </div>
</div>

<div class="form-group">
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="PHONE">Contact No.:</label>
    <div class="col-md-8">
      <input class="form-control input-sm" id="PHONE" name="PHONE" placeholder="Contact Number" type="text" value="<?php echo student_field_value($studentRecord, 'MobileNo'); ?>" required>
    </div>
  </div>
</div>

<div class="form-group">
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="USERNAME">Username:</label>
    <div class="col-md-8">
      <input class="form-control input-sm" id="USERNAME" name="USERNAME" placeholder="Username" type="text" value="<?php echo student_field_value($studentRecord, 'STUDUSERNAME'); ?>" required>
    </div>
  </div>
</div>

<div class="form-group">
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="PASS">Password:</label>
    <div class="col-md-8">
      <input class="form-control input-sm" id="PASS" name="PASS" placeholder="<?php echo $studentRecord ? 'Leave blank to keep current password' : 'Password'; ?>" type="password" <?php echo $studentRecord ? '' : 'required'; ?>>
    </div>
  </div>
</div>

<div class="form-group">
  <div class="col-md-8">
    <label class="col-md-4 control-label">Student Permissions:</label>
    <div class="col-md-8">
      <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 15px;">
        <div class="checkbox" style="margin-top: 0; margin-bottom: 8px;">
          <label style="font-weight: 600; color: #334155; cursor: pointer;">
            <input type="checkbox" name="CanCreateForm" value="1" <?php echo ($studentRecord && !empty($studentRecord->CanCreateForm)) ? 'checked' : ''; ?>>
            <i class="fa fa-wpforms" style="color: #6366f1; margin-right: 4px;"></i> Allow Student to Create Survey / Feedback Forms
          </label>
          <div class="text-muted" style="font-size: 11px; margin-left: 20px;">Permits student to build custom peer surveys and collect responses.</div>
        </div>
        <div class="checkbox" style="margin-top: 8px; margin-bottom: 0;">
          <label style="font-weight: 600; color: #334155; cursor: pointer;">
            <input type="checkbox" name="CanCreateSheet" value="1" <?php echo ($studentRecord && !empty($studentRecord->CanCreateSheet)) ? 'checked' : ''; ?>>
            <i class="fa fa-table" style="color: #10b981; margin-right: 4px;"></i> Allow Student to Create Custom Sheets
          </label>
          <div class="text-muted" style="font-size: 11px; margin-left: 20px;">Permits student to create custom spreadsheet tables and collaborate with classmates.</div>
        </div>
      </div>
    </div>
  </div>
</div>

