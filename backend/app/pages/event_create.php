<?php
/** app/pages/event_create.php */
if (!Auth::check()) redirect('/login');
if (!in_array(Auth::role(), ['work_manager','board','super_admin'], true)) {
    http_response_code(403); View::render('pages/404', ['message'=>'Access denied.']); exit;
}

$uid = Auth::id();
$editId = (int)($routeParams[0] ?? $_POST['id'] ?? 0);
$ev = $editId ? Database::one("SELECT * FROM events WHERE id = ? LIMIT 1", [$editId]) : null;
if ($editId && !$ev) { http_response_code(404); View::render('pages/404'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v = new Validator($_POST);
    $v->required('title','Title')->max('title', 150)
      ->required('type','Type')
      ->required('starts_at','Start date/time')
      ->in('type', ['GA','urgent','reunion','fundraiser'])
      ->in('visibility', ['all','batch','role'])
      ->in('status', ['draft','published','cancelled','completed']);

    if ($v->fails()) {
        $errors = $v->errors();
    } else {
        try {
            $data = [
                'title'          => trim($_POST['title']),
                'type'           => $_POST['type'],
                'status'         => $_POST['status'] ?? 'published',
                'description'    => trim($_POST['description'] ?? ''),
                'agenda'         => trim($_POST['agenda'] ?? ''),
                'starts_at'      => $_POST['starts_at'],
                'ends_at'        => !empty($_POST['ends_at']) ? $_POST['ends_at'] : null,
                'rsvp_deadline'  => !empty($_POST['rsvp_deadline']) ? $_POST['rsvp_deadline'] : null,
                'location'       => trim($_POST['location'] ?? ''),
                'online_link'    => trim($_POST['online_link'] ?? '') ?: null,
                'quorum_required'=> (int)($_POST['quorum_required'] ?? 0),
                'max_seats'      => !empty($_POST['max_seats']) ? (int)$_POST['max_seats'] : null,
                'visibility'     => $_POST['visibility'] ?? 'all',
                'batch_year'     => ($_POST['visibility']==='batch' && !empty($_POST['batch_year'])) ? (int)$_POST['batch_year'] : null,
                'role_target'    => ($_POST['visibility']==='role'  && !empty($_POST['role_target'])) ? $_POST['role_target'] : null,
            ];

            if ($editId) {
                $sets = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($data)));
                $data['id'] = $editId;
                DB::pdo()->prepare("UPDATE events SET $sets WHERE id = :id")->execute($data);
                Database::insert('audit_logs', [
                    'user_id'=>$uid,'action'=>'event_update','entity'=>'events',
                    'entity_id'=>$editId,'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
                ]);
                flash('success','Event updated.');
                redirect('/events/' . $editId);
            } else {
                $data['slug'] = unique_event_slug($data['title']);
                $data['created_by'] = $uid;
                $newId = Database::insert('events', $data);
                Database::insert('audit_logs', [
                    'user_id'=>$uid,'action'=>'event_create','entity'=>'events',
                    'entity_id'=>$newId,'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
                ]);
                flash('success','Event created.');
                redirect('/events/' . $newId);
            }
        } catch (Throwable $e) {
            if (APP_DEBUG) error_log('[event_create] ' . $e->getMessage());
            $errors['_global'] = APP_DEBUG ? $e->getMessage() : 'Could not save.';
        }
    }
}

View::render('pages/event_create', [
    'title'  => $editId ? 'Edit Event' : 'New Event',
    'ev'     => $ev,
    'errors' => $errors,
    'editId' => $editId,
]);