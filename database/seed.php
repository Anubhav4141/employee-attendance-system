<?php
function seed_demo_data(PDO $pdo): void {
    $pdo->beginTransaction();
    try {
        $pdo->exec("INSERT OR IGNORE INTO departments (name, description, status) VALUES
            ('Development','Software development and engineering','Active'),
            ('Quality Assurance','Testing and quality control','Active'),
            ('Human Resources','People operations','Active')");

        $deptDev = (int)$pdo->query("SELECT id FROM departments WHERE name='Development'")->fetchColumn();
        $deptQa = (int)$pdo->query("SELECT id FROM departments WHERE name='Quality Assurance'")->fetchColumn();

        $s = $pdo->prepare("INSERT OR IGNORE INTO employees
            (employee_code,full_name,email,phone,department_id,manager_id,designation,joining_date,status)
            VALUES (?,?,?,?,?,?,?,?,?)");
        $s->execute(['EMP001','Rahul Sharma','rahul@peoplepulse.local','9000000001',$deptDev,null,'Team Manager','2025-01-10','Active']);
        $rahul = (int)$pdo->query("SELECT id FROM employees WHERE employee_code='EMP001'")->fetchColumn();

        $s->execute(['EMP002','Amit Verma','amit@peoplepulse.local','9000000002',$deptDev,$rahul,'Software Developer','2025-03-15','Active']);
        $s->execute(['EMP003','Neha Singh','neha@peoplepulse.local','9000000003',$deptQa,$rahul,'QA Engineer','2025-04-20','Active']);
        $amit = (int)$pdo->query("SELECT id FROM employees WHERE employee_code='EMP002'")->fetchColumn();

        $u = $pdo->prepare("INSERT OR IGNORE INTO users (username,password,role,employee_id) VALUES (?,?,?,?)");
        $u->execute(['admin@peoplepulse.local',password_hash('Admin@123',PASSWORD_DEFAULT),'admin',null]);
        $u->execute(['manager@peoplepulse.local',password_hash('Manager@123',PASSWORD_DEFAULT),'manager',$rahul]);
        $u->execute(['employee@peoplepulse.local',password_hash('Employee@123',PASSWORD_DEFAULT),'employee',$amit]);

        $c = $pdo->prepare("INSERT OR IGNORE INTO performance_criteria (name,description,status) VALUES (?,?,?)");
        $criteria = [
            ['Communication','Ability to communicate clearly and effectively.','Active'],
            ['Technical Skills','Technical knowledge and ability to complete assigned work.','Active'],
            ['Team Work','Ability to cooperate and work effectively with the team.','Active'],
            ['Functionality','Regularity, attendance and timely completion of work.','Active'],
        ];
        foreach ($criteria as $row) $c->execute($row);

        $g = $pdo->prepare("INSERT INTO goals (employee_id,title,description,target,progress,due_date,status) VALUES (?,?,?,?,?,?,?)");
        $g->execute([$amit,'Complete Attendance Module','Complete the assigned attendance management module.','Finish all assigned attendance tasks',50,date('Y-m-d',strtotime('+15 days')),'In Progress']);
        $g->execute([$amit,'Improve Code Quality','Reduce bugs and improve maintainability.','Keep assigned module defects below 5',25,date('Y-m-d',strtotime('+30 days')),'In Progress']);

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
