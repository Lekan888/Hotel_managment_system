<?php
// Shared page controller for the individual management modules.
$insidePages = true;
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$definitions = [
'guests'=>['title'=>'Guests','table'=>'guests','id'=>'guest_id','fields'=>['first_name'=>'First name','last_name'=>'Last name','phone_number'=>'Phone number','email'=>'Email'],'auto'=>true],
'rooms'=>['title'=>'Rooms','table'=>'rooms','id'=>'room_id','fields'=>['room_number'=>'Room number','room_type'=>'Room type','price_per_night'=>'Price per night (₦)','room_status'=>'Room status','capacity'=>'Capacity'],'auto'=>true,'readonly'=>true],
'bookings'=>['title'=>'Bookings','table'=>'bookings','id'=>'booking_id','fields'=>['guest_id'=>'Guest','room_id'=>'Room','booking_date'=>'Booking date','check_in_date'=>'Check-in date','check_out_date'=>'Check-out date'],'auto'=>false],
'payments'=>['title'=>'Payments','table'=>'payments','id'=>'payment_id','fields'=>['booking_id'=>'Booking','amount'=>'Amount (₦)','payment_date'=>'Payment date','payment_method'=>'Payment method','payment_status'=>'Payment status'],'auto'=>false],
'check_ins'=>['title'=>'Check-ins','table'=>'check_ins','id'=>'check_in_id','fields'=>['booking_id'=>'Booking','staff_id'=>'Staff member','check_in_date_time'=>'Check-in date and time'],'auto'=>false],
'check_outs'=>['title'=>'Check-outs','table'=>'check_outs','id'=>'check_out_id','fields'=>['booking_id'=>'Booking','staff_id'=>'Staff member','check_out_date_time'=>'Check-out date and time'],'auto'=>false],
'staffs'=>['title'=>'Staff','table'=>'staffs','id'=>'staff_id','fields'=>['first_name'=>'First name','last_name'=>'Last name','phone_number'=>'Phone number','email'=>'Email'],'auto'=>true,'readonly'=>true],
];
if (!isset($module) || !isset($definitions[$module])) exit('Unknown module');
$def=$definitions[$module]; $pageTitle=$def['title']; $error='';
function optionsFor(PDO $pdo, string $field): array {
    return match($field) {
        'guest_id'=>$pdo->query("SELECT guest_id AS id, CONCAT(first_name,' ',last_name) AS label FROM guests ORDER BY first_name")->fetchAll(),
        'room_id'=>$pdo->query("SELECT room_id AS id, CONCAT('Room ',room_number,' — ',room_type,' (₦',FORMAT(price_per_night,0),')') AS label FROM rooms WHERE room_status='Available' ORDER BY room_number")->fetchAll(),
        'booking_id'=>($GLOBALS['module']==='check_ins' ? $pdo->query("SELECT booking_id AS id, CONCAT('Booking #',booking_id,' — ',booking_status) AS label FROM bookings WHERE booking_status='Confirmed' ORDER BY booking_id DESC")->fetchAll() : ($GLOBALS['module']==='check_outs' ? $pdo->query("SELECT booking_id AS id, CONCAT('Booking #',booking_id,' — ',booking_status) AS label FROM bookings WHERE booking_status='Checked-In' ORDER BY booking_id DESC")->fetchAll() : $pdo->query("SELECT booking_id AS id, CONCAT('Booking #',booking_id,' — ',booking_status) AS label FROM bookings WHERE booking_status NOT IN ('Cancelled','Completed') ORDER BY booking_id DESC")->fetchAll())),
        'staff_id'=>$pdo->query("SELECT staff_id AS id, CONCAT(first_name,' ',last_name) AS label FROM staffs ORDER BY first_name")->fetchAll(),
        default=>[]
    };
}
if ($_SERVER['REQUEST_METHOD']==='POST' && empty($def['readonly'])) {
    try {
        $values=[];
        foreach ($def['fields'] as $field=>$label) {
            $value=trim($_POST[$field] ?? '');
            if ($value==='') throw new RuntimeException("Please complete: {$label}.");
            $values[$field]=$value;
        }
        if ($module==='bookings') {
            if ($values['check_out_date'] <= $values['check_in_date']) throw new RuntimeException('Check-out date must be after check-in date.');
            $pdo->beginTransaction();
            $id=nextId($pdo,'bookings','booking_id');
            $stmt=$pdo->prepare("INSERT INTO bookings (booking_id,guest_id,room_id,booking_date,check_in_date,check_out_date,booking_status) VALUES (?,?,?,?,?,?, 'Confirmed')");
            $stmt->execute([$id,$values['guest_id'],$values['room_id'],$values['booking_date'],$values['check_in_date'],$values['check_out_date']]);
            $pdo->prepare("UPDATE rooms SET room_status='Reserved' WHERE room_id=?")->execute([$values['room_id']]);
            $pdo->commit();
        } elseif ($module==='payments') {
            $id=nextId($pdo,'payments','payment_id');
            $stmt=$pdo->prepare("INSERT INTO payments (payment_id,booking_id,amount,payment_date,payment_method,payment_status) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$id,$values['booking_id'],$values['amount'],$values['payment_date'],$values['payment_method'],$values['payment_status']]);
        } elseif ($module==='check_ins') {
            $pdo->beginTransaction(); $id=nextId($pdo,'check_ins','check_in_id');
            $stmt=$pdo->prepare("INSERT INTO check_ins (check_in_id,booking_id,staff_id,check_in_date_time) VALUES (?,?,?,?)");
            $stmt->execute([$id,$values['booking_id'],$values['staff_id'],$values['check_in_date_time']]);
            $pdo->prepare("UPDATE bookings SET booking_status='Checked-In' WHERE booking_id=?")->execute([$values['booking_id']]);
            $pdo->prepare("UPDATE rooms r JOIN bookings b ON b.room_id=r.room_id SET r.room_status='Occupied' WHERE b.booking_id=?")->execute([$values['booking_id']]); $pdo->commit();
        } elseif ($module==='check_outs') {
            $pdo->beginTransaction(); $id=nextId($pdo,'check_outs','check_out_id');
            $stmt=$pdo->prepare("INSERT INTO check_outs (check_out_id,booking_id,staff_id,check_out_date_time) VALUES (?,?,?,?)");
            $stmt->execute([$id,$values['booking_id'],$values['staff_id'],$values['check_out_date_time']]);
            $pdo->prepare("UPDATE bookings SET booking_status='Completed' WHERE booking_id=?")->execute([$values['booking_id']]);
            $pdo->prepare("UPDATE rooms r JOIN bookings b ON b.room_id=r.room_id SET r.room_status='Available' WHERE b.booking_id=?")->execute([$values['booking_id']]); $pdo->commit();
        } else {
            $columns=array_keys($values); $sql='INSERT INTO '.$def['table'].' ('.implode(',',array_map(fn($c)=>"`$c`",$columns)).') VALUES ('.implode(',',array_fill(0,count($columns),'?')).')';
            $pdo->prepare($sql)->execute(array_values($values));
        }
        flash($def['title'].' record saved successfully.'); redirect(basename($_SERVER['PHP_SELF']));
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error=$ex->getMessage();
    }
}
$rows=[];
if ($module==='guests') $rows=$pdo->query("SELECT * FROM guests ORDER BY guest_id DESC")->fetchAll();
if ($module==='rooms') $rows=$pdo->query("SELECT * FROM rooms ORDER BY room_number")->fetchAll();
if ($module==='bookings') $rows=$pdo->query("SELECT b.*,CONCAT(g.first_name,' ',g.last_name) guest_name,r.room_number FROM bookings b JOIN guests g ON g.guest_id=b.guest_id JOIN rooms r ON r.room_id=b.room_id ORDER BY b.booking_id DESC")->fetchAll();
if ($module==='payments') $rows=$pdo->query("SELECT p.*,CONCAT(g.first_name,' ',g.last_name) guest_name FROM payments p JOIN bookings b ON b.booking_id=p.booking_id JOIN guests g ON g.guest_id=b.guest_id ORDER BY p.payment_id DESC")->fetchAll();
if ($module==='check_ins') $rows=$pdo->query("SELECT c.*,CONCAT(g.first_name,' ',g.last_name) guest_name,r.room_number,CONCAT(s.first_name,' ',s.last_name) staff_name FROM check_ins c JOIN bookings b ON b.booking_id=c.booking_id JOIN guests g ON g.guest_id=b.guest_id JOIN rooms r ON r.room_id=b.room_id JOIN staffs s ON s.staff_id=c.staff_id ORDER BY c.check_in_id DESC")->fetchAll();
if ($module==='check_outs') $rows=$pdo->query("SELECT c.*,CONCAT(g.first_name,' ',g.last_name) guest_name,r.room_number,CONCAT(s.first_name,' ',s.last_name) staff_name FROM check_outs c JOIN bookings b ON b.booking_id=c.booking_id JOIN guests g ON g.guest_id=b.guest_id JOIN rooms r ON r.room_id=b.room_id JOIN staffs s ON s.staff_id=c.staff_id ORDER BY c.check_out_id DESC")->fetchAll();
if ($module==='staffs') $rows=$pdo->query("SELECT * FROM staffs ORDER BY staff_id")->fetchAll();
require __DIR__.'/header.php';
?>
<div class="section-heading page-heading"><div><p class="eyebrow">HOTEL OPERATIONS</p><h1><?= e($def['title']) ?></h1><p class="muted">Manage and review <?= strtolower(e($def['title'])) ?> records.</p></div></div>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
<?php if (empty($def['readonly'])): ?>
<div class="panel form-panel"><div class="panel-heading"><div><p class="eyebrow">NEW RECORD</p><h2><?= $module==='bookings'?'Create a booking':($module==='payments'?'Record a payment':'Add '.$def['title']) ?></h2></div><span class="panel-mark">＋</span></div>
<form method="post" class="form-grid">
<?php foreach ($def['fields'] as $field=>$label): ?>
<div class="form-field"><label for="<?= e($field) ?>"><?= e($label) ?></label>
<?php if (in_array($field,['guest_id','room_id','booking_id','staff_id'],true)): $opts=optionsFor($pdo,$field); ?>
<select id="<?= e($field) ?>" name="<?= e($field) ?>" required><option value="">Select <?= e(strtolower($label)) ?></option><?php foreach($opts as $opt): ?><option value="<?= e($opt['id']) ?>" <?= (($_POST[$field]??'')==$opt['id'])?'selected':'' ?>><?= e($opt['label']) ?></option><?php endforeach; ?></select>
<?php elseif ($field==='room_type'): ?><select name="room_type" id="room_type" required><?php foreach(['Standard','Deluxe','Executive','Suite'] as $v): ?><option><?= e($v) ?></option><?php endforeach; ?></select>
<?php elseif ($field==='room_status'): ?><select name="room_status" id="room_status" required><?php foreach(['Available','Occupied','Reserved'] as $v): ?><option><?= e($v) ?></option><?php endforeach; ?></select>
<?php elseif ($field==='booking_status'): ?><select name="booking_status" id="booking_status" required><?php foreach(['Confirmed','Cancelled'] as $v): ?><option><?= e($v) ?></option><?php endforeach; ?></select>
<?php elseif ($field==='payment_method'): ?><select name="payment_method" id="payment_method" required><?php foreach(['Card','Bank Transfer','Cash'] as $v): ?><option><?= e($v) ?></option><?php endforeach; ?></select>
<?php elseif ($field==='payment_status'): ?><select name="payment_status" id="payment_status" required><?php foreach(['Completed','Pending'] as $v): ?><option><?= e($v) ?></option><?php endforeach; ?></select>
<?php else: $type=match($field){'email'=>'email','price_per_night','capacity','amount'=>'number','booking_date','check_in_date','check_out_date'=>'date','check_in_date_time','check_out_date_time'=>'datetime-local',default=>'text'}; ?><input type="<?= $type ?>" id="<?= e($field) ?>" name="<?= e($field) ?>" <?= $type==='number'?'min="0" step="0.01"':'' ?> value="<?= e($_POST[$field]??'') ?>" required><?php endif; ?>
</div><?php endforeach; ?>
<div class="form-actions"><button class="btn-primary" type="submit">Save <?= e(rtrim($def['title'],'s')) ?> <span>→</span></button></div>
</form></div>
<?php endif; ?>
<div class="section-heading table-title"><div><p class="eyebrow">DATABASE RECORDS</p><h2><?= e($def['title']) ?> directory <span class="count-pill"><?= count($rows) ?></span></h2></div></div>
<div class="panel table-panel"><div class="table-wrap"><table><thead><tr>
<?php if ($module==='guests'): ?><th>ID</th><th>First name</th><th>Last name</th><th>Phone</th><th>Email</th>
<?php elseif ($module==='rooms'): ?><th>ID</th><th>Room</th><th>Type</th><th>Price / night</th><th>Capacity</th><th>Status</th>
<?php elseif ($module==='bookings'): ?><th>ID</th><th>Guest</th><th>Room</th><th>Booked on</th><th>Check-in</th><th>Check-out</th><th>Status</th>
<?php elseif ($module==='payments'): ?><th>ID</th><th>Booking</th><th>Guest</th><th>Amount</th><th>Date</th><th>Method</th><th>Status</th>
<?php elseif ($module==='check_ins'): ?><th>ID</th><th>Booking</th><th>Guest</th><th>Room</th><th>Staff</th><th>Check-in time</th>
<?php elseif ($module==='check_outs'): ?><th>ID</th><th>Booking</th><th>Guest</th><th>Room</th><th>Staff</th><th>Check-out time</th>
<?php else: ?><th>ID</th><th>First name</th><th>Last name</th><th>Phone</th><th>Email</th><?php endif; ?></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="8" class="empty">No records found.</td></tr><?php endif; ?>
<?php foreach($rows as $r): ?><tr>
<?php if ($module==='guests'||$module==='staffs'): ?><td>#<?= e($r[$def['id']]) ?></td><td><?= e($r['first_name']) ?></td><td><?= e($r['last_name']) ?></td><td><?= e($r['phone_number']) ?></td><td><?= e($r['email']) ?></td>
<?php elseif ($module==='rooms'): ?><td>#<?= e($r['room_id']) ?></td><td class="strong">Room <?= e($r['room_number']) ?></td><td><?= e($r['room_type']) ?></td><td>₦<?= number_format((float)$r['price_per_night'],0) ?></td><td><?= e($r['capacity']) ?></td><td><span class="status <?= statusClass($r['room_status']) ?>"><?= e($r['room_status']) ?></span></td>
<?php elseif ($module==='bookings'): ?><td>#<?= e($r['booking_id']) ?></td><td><?= e($r['guest_name']) ?></td><td>Room <?= e($r['room_number']) ?></td><td><?= e($r['booking_date']) ?></td><td><?= e($r['check_in_date']) ?></td><td><?= e($r['check_out_date']) ?></td><td><span class="status <?= statusClass($r['booking_status']) ?>"><?= e($r['booking_status']) ?></span></td>
<?php elseif ($module==='payments'): ?><td>#<?= e($r['payment_id']) ?></td><td>#<?= e($r['booking_id']) ?></td><td><?= e($r['guest_name']) ?></td><td>₦<?= number_format((float)$r['amount'],0) ?></td><td><?= e($r['payment_date']) ?></td><td><?= e($r['payment_method']) ?></td><td><span class="status <?= statusClass($r['payment_status']) ?>"><?= e($r['payment_status']) ?></span></td>
<?php else: ?><td>#<?= e($r[$def['id']]) ?></td><td>#<?= e($r['booking_id']) ?></td><td><?= e($r['guest_name']) ?></td><td>Room <?= e($r['room_number']) ?></td><td><?= e($r['staff_name']) ?></td><td><?= e($r[$module==='check_ins'?'check_in_date_time':'check_out_date_time']) ?></td><?php endif; ?>
</tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require __DIR__.'/footer.php'; ?>
