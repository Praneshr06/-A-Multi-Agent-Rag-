<?php
require_once("../../../include/initialize.php");

if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

if (!isset($content)) {
	redirect("route.php");
}

ensure_platform_tables();
$classrooms = Classroom::list_all();
?>

<div class="page-header">
  <h1><i class="fa fa-graduation-cap"></i> Classroom Management</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo web_root; ?>admin/index.php">Admin</a></li>
    <li class="active">Classrooms</li>
  </ol>
</div>

<style>
.classroom-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
}
.classroom-card .btn-default:hover {
  background-color: #f8fafc !important;
  border-color: #cbd5e1 !important;
}
</style>

<div class="content-card" style="margin-bottom: 24px; border: none; background: transparent; box-shadow: none; padding: 0;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; background: white; padding: 15px 24px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <h3 style="margin: 0; font-weight: 700; color: #1e293b;"><i class="fa fa-list"></i> Active Classrooms</h3>
    <a href="route.php?view=add" class="btn btn-primary" style="font-weight: 600; border-radius: 8px; padding: 8px 16px;"><i class="fa fa-plus-circle"></i> New Classroom</a>
  </div>

  <div class="row">
    <?php foreach ($classrooms as $class) : ?>
      <div class="col-md-4 col-sm-6" style="margin-bottom: 24px;">
        <div class="classroom-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column; height: 380px;">
          
          <!-- Card Header (Gradient Banner) -->
          <div class="card-banner" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); padding: 22px 20px; color: white; position: relative;">
            <!-- Status Badge -->
            <div style="position: absolute; top: 15px; right: 15px;">
              <?php if ($class->Status == 'Active') : ?>
                <span class="label label-success" style="background: #10b981; border: none; padding: 4px 8px; border-radius: 4px; font-weight: 600;">Active</span>
              <?php else : ?>
                <span class="label label-default" style="background: #64748b; border: none; padding: 4px 8px; border-radius: 4px; font-weight: 600;">Inactive</span>
              <?php endif; ?>
            </div>
            
            <h3 style="margin: 0 0 8px 0; font-weight: 700; font-size: 18px; max-width: calc(100% - 70px); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php echo htmlspecialchars($class->ClassName); ?>">
              <?php echo htmlspecialchars($class->ClassName); ?>
            </h3>
            <div style="font-size: 12px; opacity: 0.95; display: flex; align-items: center; gap: 6px;">
              <i class="fa fa-key"></i> Code: <strong style="background: rgba(255,255,255,0.25); padding: 2px 6px; border-radius: 4px; letter-spacing: 0.5px;"><?php echo htmlspecialchars($class->ClassCode); ?></strong>
            </div>
          </div>

          <!-- Card Body -->
          <div class="card-body" style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; background: white;">
            <p style="color: #64748b; font-size: 13px; line-height: 1.5; margin: 0 0 15px 0; min-height: 40px; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
              <?php 
                echo !empty($class->Description) 
                  ? htmlspecialchars($class->Description)
                  : '<em class="text-muted">No description provided.</em>'; 
              ?>
            </p>
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 12px; font-size: 13px; color: #475569;">
              <span><i class="fa fa-users" style="color: #3b82f6; margin-right: 4px;"></i> <strong><?php echo $class->MemberCount; ?></strong> Student<?php echo $class->MemberCount == 1 ? '' : 's'; ?> Enrolled</span>
              <a href="controller.php?action=regenerate&id=<?php echo $class->ClassID; ?>" class="btn btn-link btn-xs" style="color: #2563eb; padding: 0; font-weight: 600;" title="Regenerate code"><i class="fa fa-refresh"></i> New Code</a>
            </div>
          </div>

          <!-- Card Actions Footer -->
          <div class="card-footer" style="padding: 15px 20px; background: #f8fafc; border-top: 1px solid #f1f5f9; display: flex; flex-direction: column; gap: 8px;">
            <!-- Main Classroom Action Tabs -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px;">
              <a href="route.php?view=lessons&id=<?php echo $class->ClassID; ?>" class="btn btn-default btn-xs" style="display: flex; flex-direction: column; align-items: center; gap: 3px; padding: 6px; font-weight: 600; color: #475569; border-color: #e2e8f0; background: white;"><i class="fa fa-book" style="color: #10b981; font-size: 14px;"></i> Lessons</a>
              <a href="route.php?view=materials&id=<?php echo $class->ClassID; ?>" class="btn btn-default btn-xs" style="display: flex; flex-direction: column; align-items: center; gap: 3px; padding: 6px; font-weight: 600; color: #475569; border-color: #e2e8f0; background: white;"><i class="fa fa-folder-open" style="color: #06b6d4; font-size: 14px;"></i> Materials</a>
              <a href="route.php?view=exercises&id=<?php echo $class->ClassID; ?>" class="btn btn-default btn-xs" style="display: flex; flex-direction: column; align-items: center; gap: 3px; padding: 6px; font-weight: 600; color: #475569; border-color: #e2e8f0; background: white;"><i class="fa fa-pencil" style="color: #6366f1; font-size: 14px;"></i> Exercises</a>
            </div>
            
            <!-- Secondary Utilities & Management -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px;">
              <a href="route.php?view=attendance&id=<?php echo $class->ClassID; ?>" class="btn btn-default btn-xs" style="padding: 6px; font-weight: 600; color: #475569; border-color: #e2e8f0; background: white; text-align: center;"><i class="fa fa-calendar-check-o" style="color: #f59e0b; margin-right: 4px;"></i> Attendance</a>
              <a href="route.php?view=ai_planner&id=<?php echo $class->ClassID; ?>" class="btn btn-default btn-xs" style="padding: 6px; font-weight: 600; color: #475569; border-color: #e2e8f0; background: white; text-align: center;"><i class="fa fa-magic" style="color: #8b5cf6; margin-right: 4px;"></i> AI Planner</a>
            </div>

            <!-- Bottom Control Links (Edit / Delete) -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 5px; font-size: 12px; border-top: 1px solid #f1f5f9; padding-top: 8px;">
              <a href="route.php?view=edit&id=<?php echo $class->ClassID; ?>" style="color: #64748b; font-weight: 600; text-decoration: none;"><i class="fa fa-edit" style="color: #3b82f6;"></i> Edit</a>
              <a href="../lesson/index.php" style="color: #64748b; font-weight: 600; text-decoration: none;"><i class="fa fa-globe" style="color: #64748b;"></i> Global Lessons</a>
              <a href="controller.php?action=delete&id=<?php echo $class->ClassID; ?>" onclick="return confirm('Are you sure you want to delete this classroom?');" style="color: #ef4444; font-weight: 600; text-decoration: none;"><i class="fa fa-trash" style="color: #ef4444;"></i> Delete</a>
            </div>
          </div>
          
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php if (count($classrooms) == 0) : ?>
<div class="content-card">
  <div class="alert alert-info" style="margin-bottom: 0;">
    <i class="fa fa-info-circle"></i> No classrooms created yet. <a href="route.php?view=add">Create your first classroom</a>.
  </div>
</div>
<?php endif; ?>
