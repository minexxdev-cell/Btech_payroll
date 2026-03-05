<?php
// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }
// // Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

// Set JSON header first
header('Content-Type: application/json');

try {
    // Include config file
    $config_path = dirname(dirname(__FILE__)) . '/config.php';
    if (!file_exists($config_path)) {
        throw new Exception("Config file not found at: " . $config_path);
    }
    include($config_path);

    // Check database connection
    if (!isset($db) || !$db) {
        throw new Exception("Database connection not established");
    }

    // Get case parameter
    $case = isset($_GET['case']) ? $_GET['case'] : '';

    switch($case) {
        case 'LoginProcessHandler':
            LoginProcessHandler();
            break;
        case 'AttendanceProcessHandler':
            AttendanceProcessHandler();
            break;
        case 'LoadingAttendance':
            LoadingAttendance();
            break;
        case 'LoadingSalaries':
            LoadingSalaries();
            break;
        case 'LoadingEmployees':
            LoadingEmployees();
            break;
        case 'AssignPayheadsToEmployee':
            AssignPayheadsToEmployee();
            break;
        case 'InsertUpdateHolidays':
            InsertUpdateHolidays();
            break;
        case 'GetHolidayByID':
            GetHolidayByID();
            break;
        case 'DeleteHolidayByID':
            DeleteHolidayByID();
            break;
        case 'LoadingHolidays':
            LoadingHolidays();
            break;
        case 'InsertUpdatePayheads':
            InsertUpdatePayheads();
            break;
        case 'GetPayheadByID':
            GetPayheadByID();
            break;
        case 'DeletePayheadByID':
            DeletePayheadByID();
            break;
        case 'LoadingPayheads': 
            LoadingPayheads();
            break;
        case 'GetAllPayheadsExceptEmployeeHave':
            GetAllPayheadsExceptEmployeeHave();
            break;
        case 'GetEmployeePayheadsByID':
            GetEmployeePayheadsByID();
            break;
        case 'GetEmployeeByID':
            GetEmployeeByID();
            break;
        case 'DeleteEmployeeByID':
            DeleteEmployeeByID();
            break;
        case 'EditEmployeeDetailsByID':
            EditEmployeeDetailsByID();
            break;
        case 'GeneratePaySlip':
            GeneratePaySlip();
            break;
		case 'GetAllEmployees':
    		GetAllEmployees();
    		break;
		case 'AdminApplyLeave':
    		AdminApplyLeave();
    			break;
        case 'SendPaySlipByMail':
            SendPaySlipByMail();
            break;
        case 'EditProfileByID':
            EditProfileByID();
            break;
        case 'EditLoginDataByID':
            EditLoginDataByID();
            break;
        case 'LoadingAllLeaves':
            LoadingAllLeaves();
            break;
        case 'LoadingMyLeaves':
            LoadingMyLeaves();
            break;
        case 'ApplyLeaveToAdminApproval':
            ApplyLeaveToAdminApproval();
            break;
        case 'ApproveLeaveApplication':
            ApproveLeaveApplication();
            break;
        case 'RejectLeaveApplication':
            RejectLeaveApplication();
            break;
		case 'AddNewEmployee':
    		AddNewEmployee();
    		break;
		case 'LoadingAllEmployeeSalary':
    		LoadingAllEmployeeSalary();
    		break;
		case 'GetEmployeeSalaryDetails':
		    GetEmployeeSalaryDetails();
		    break;
		case 'GenerateSalaryForEmployee':
    		GenerateSalaryForEmployee();
    		break;

        default:
            echo json_encode(['code' => 404, 'result' => 'Invalid request: ' . $case]);
            break;
    }

} catch (Exception $e) {
    echo json_encode([
        'code' => 500,
        'result' => 'Server error: ' . $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
}

function LoginProcessHandler() {
    global $db;
    $result = array();

    try {
        // Validate POST data exists
        if (!isset($_POST['code']) || !isset($_POST['password'])) {
            echo json_encode([
                'result' => 'Login credentials are required.',
                'code' => 3
            ]);
            return;
        }

        // Get and sanitize inputs
        $code = mysqli_real_escape_string($db, trim($_POST['code']));
        $password = trim($_POST['password']);
        
        if (empty($code) || empty($password)) {
            echo json_encode([
                'result' => 'Login Details should not be blank.',
                'code' => 3
            ]);
            return;
        }

        // Check admin login
        $adminQuery = "SELECT * FROM `" . DB_PREFIX . "admin` WHERE `admin_code` = '$code' LIMIT 1";
        $adminCheck = mysqli_query($db, $adminQuery);
        
        if (!$adminCheck) {
            throw new Exception("Admin query failed: " . mysqli_error($db));
        }
        
        if (mysqli_num_rows($adminCheck) == 1) {
            $adminData = mysqli_fetch_assoc($adminCheck);
            
            // Verify password
            if ($adminData['admin_password'] === sha1($password)) {
                // REMOVED: session_start(); - already started in config.php
                $_SESSION['Admin_ID'] = $adminData['admin_id'];
                $_SESSION['Login_Type'] = 'admin';
                
                echo json_encode([
                    'result' => BASE_URL . 'employees.php',
                    'code' => 0
                ]);
                return;
            }
        }
        
        // Check employee login
        $empQuery = "SELECT * FROM `" . DB_PREFIX . "employees` WHERE `emp_code` = '$code' LIMIT 1";
        $empCheck = mysqli_query($db, $empQuery);
        
        if (!$empCheck) {
            throw new Exception("Employee query failed: " . mysqli_error($db));
        }
        
        if (mysqli_num_rows($empCheck) == 1) {
            $empData = mysqli_fetch_assoc($empCheck);
            
            // Verify password
            if ($empData['emp_password'] === sha1($password)) {
                // REMOVED: session_start(); - already started in config.php
                $_SESSION['Admin_ID'] = $empData['emp_id'];
                $_SESSION['Login_Type'] = 'emp';
                
                echo json_encode([
                    'result' => BASE_URL . 'profile.php',
                    'code' => 0
                ]);
                return;
            }
        }
        
        // Login failed
        echo json_encode([
            'result' => 'Invalid Login Details.',
            'code' => 1
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'result' => 'Login error: ' . $e->getMessage(),
            'code' => 2
        ]);
    }
}


function AttendanceProcessHandler() {
	global $userData, $db;
	$result = array();

	$emp_code = $userData['emp_code'];
	$attendance_date = date('Y-m-d');
	$attendanceSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "attendance` WHERE `emp_code` = '$emp_code' AND `attendance_date` = '$attendance_date'");
	if ( $attendanceSQL ) {
		$attendanceROW = mysqli_num_rows($attendanceSQL);
		if ( $attendanceROW == 0 ) {
			$action_name = 'punchin';
		} else {
			$attendanceDATA = mysqli_fetch_assoc($attendanceSQL);
			if ( $attendanceDATA['action_name'] == 'punchin' ) {
				$action_name = 'punchout';
			} else {
				$action_name = 'punchin';
			}
		}
	} else {
		$attendanceROW = 0;
		$action_name = 'punchin';
	}
	$action_time = date('H:i:s');
	$emp_desc = addslashes($_POST['desc']);

    $insertSQL = mysqli_query($db, "INSERT INTO `" . DB_PREFIX . "attendance`(`emp_code`, `attendance_date`, `action_name`, `action_time`, `emp_desc`) VALUES ('$emp_code', '$attendance_date', '$action_name', '$action_time', '$emp_desc')");
    if ( $insertSQL ) {
    	$result['next'] = ($action_name == 'punchin' ? 'Punch Out' : 'Punch In');
    	$result['complete'] = $attendanceROW + 1;
        $result['result'] = 'You have successfully punched in.';
		$result['code'] = 0;
    } else {
    	$result['result'] = 'Something went wrong, please try again.';
	    $result['code'] = 1;
    }

    echo json_encode($result);
}

function LoadingAttendance() {
	global $db;
	$requestData = $_REQUEST;
	$columns = array(
		0 => 'attendance_date',
		1 => 'emp_code',
		2 => 'first_name',
		3 => 'action_time',
		4 => 'emp_desc'
	);

	// Get total count
	$sql = "SELECT COUNT(DISTINCT CONCAT(emp_code, '-', attendance_date)) as total FROM `" . DB_PREFIX . "attendance`";
	$query = mysqli_query($db, $sql);
	$totalRow = mysqli_fetch_assoc($query);
	$totalData = $totalRow['total'];
	$totalFiltered = $totalData;

	// Build main query
	$sql = "SELECT 
				att.attendance_date,
				att.emp_code,
				emp.first_name,
				emp.last_name,
				GROUP_CONCAT(att.action_name ORDER BY att.action_time SEPARATOR ',') as actions,
				GROUP_CONCAT(att.action_time ORDER BY att.action_time SEPARATOR ',') as times,
				GROUP_CONCAT(att.emp_desc ORDER BY att.action_time SEPARATOR ',') as descs
			FROM `" . DB_PREFIX . "attendance` AS att
			LEFT JOIN `" . DB_PREFIX . "employees` AS emp ON att.emp_code = emp.emp_code
			WHERE 1=1";

	// Add search filter
	if (!empty($requestData['search']['value'])) {
		$search = mysqli_real_escape_string($db, $requestData['search']['value']);
		$sql .= " AND (att.attendance_date LIKE '%" . $search . "%'
				OR att.emp_code LIKE '%" . $search . "%'
				OR CONCAT(emp.first_name, ' ', emp.last_name) LIKE '%" . $search . "%')";
	}

	// Group by employee and date
	$sql .= " GROUP BY att.emp_code, att.attendance_date";

	// Get filtered count
	$countQuery = mysqli_query($db, "SELECT COUNT(*) as total FROM (" . $sql . ") as filtered");
	if ($countQuery) {
		$countRow = mysqli_fetch_assoc($countQuery);
		$totalFiltered = $countRow['total'];
	}

	// Add ordering and limit
	$orderColumn = isset($requestData['order'][0]['column']) ? $requestData['order'][0]['column'] : 0;
	$orderDir = isset($requestData['order'][0]['dir']) ? $requestData['order'][0]['dir'] : 'DESC';
	
	$sql .= " ORDER BY att.attendance_date " . $orderDir;
	$sql .= " LIMIT " . intval($requestData['start']) . ", " . intval($requestData['length']);

	$query = mysqli_query($db, $sql);

	if (!$query) {
		echo json_encode([
			"draw" => intval($requestData['draw']),
			"recordsTotal" => 0,
			"recordsFiltered" => 0,
			"data" => [],
			"error" => mysqli_error($db)
		]);
		exit;
	}

	$data = array();
	while ($row = mysqli_fetch_assoc($query)) {
		$nestedData = array();
		
		// Date
		$nestedData[] = date('d-m-Y', strtotime($row['attendance_date']));
		
		// Employee Code
		$nestedData[] = $row["emp_code"];
		
		// Employee Name
		$nestedData[] = $row["first_name"] . ' ' . $row["last_name"];
		
		// Split the concatenated values
		$times = explode(',', $row["times"]);
		$descs = explode(',', $row["descs"]);
		
		// Punch In Time
		$nestedData[] = isset($times[0]) ? date('h:i:s A', strtotime($times[0])) : 'N/A';
		
		// Punch In Message
		$nestedData[] = isset($descs[0]) ? $descs[0] : 'N/A';
		
		// Punch Out Time
		$nestedData[] = isset($times[1]) ? date('h:i:s A', strtotime($times[1])) : 'N/A';
		
		// Punch Out Message
		$nestedData[] = isset($descs[1]) ? $descs[1] : 'N/A';
		
		// Calculate Work Hours
		if (isset($times[0]) && isset($times[1])) {
			$datetime1 = new DateTime($times[0]);
			$datetime2 = new DateTime($times[1]);
			$interval = $datetime1->diff($datetime2);
			$nestedData[] = $interval->format('%h Hrs | %i Min');
		} else {
			$nestedData[] = '0 Hrs';
		}

		$data[] = $nestedData;
	}

	$json_data = array(
		"draw" => intval($requestData['draw']),
		"recordsTotal" => intval($totalData),
		"recordsFiltered" => intval($totalFiltered),
		"data" => $data
	);

	echo json_encode($json_data);
}


function LoadingSalaries() {
    global $db;
    
    // Clear any previous output
    ob_clean();
    
    // Set headers
    header('Content-Type: application/json');
    
    try {
        $requestData = $_REQUEST;
        
        // Check if Login_Type is set
        if (!isset($_SESSION['Login_Type'])) {
            echo json_encode([
                "draw" => isset($requestData['draw']) ? intval($requestData['draw']) : 1,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => [],
                "error" => "Session Login_Type not set"
            ]);
            exit;
        }
        
        if ($_SESSION['Login_Type'] == 'admin') {
            $columns = array(
                0 => 'emp_code',
                1 => 'first_name',
                2 => 'last_name',
                3 => 'pay_month',
                4 => 'earning_total',
                5 => 'deduction_total',
                6 => 'net_salary'
            );

            // Get total count
            $sql = "SELECT `emp_code` FROM `" . DB_PREFIX . "salaries`";
            $query = mysqli_query($db, $sql);
            
            if (!$query) {
                echo json_encode([
                    "draw" => isset($requestData['draw']) ? intval($requestData['draw']) : 1,
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => [],
                    "error" => "Query failed: " . mysqli_error($db)
                ]);
                exit;
            }
            
            $totalData = mysqli_num_rows($query);
            $totalFiltered = $totalData;

            // Build main query (removed GROUP BY to avoid MySQL strict mode issues)
            $sql = "SELECT 
                        emp.emp_code, 
                        emp.first_name, 
                        emp.last_name, 
                        salary.pay_month,
                        salary.earning_total,
                        salary.deduction_total,
                        salary.net_salary
                    FROM `" . DB_PREFIX . "employees` AS emp
                    INNER JOIN `" . DB_PREFIX . "salaries` AS salary ON emp.emp_code = salary.emp_code
                    WHERE 1=1";

            // Add search filter
            if (!empty($requestData['search']['value'])) {
                $sql .= " AND (`salary`.`emp_code` LIKE '" . $requestData['search']['value'] . "%'";
                $sql .= " OR CONCAT(TRIM(`emp`.`first_name`), ' ', TRIM(`emp`.`last_name`)) LIKE '" . $requestData['search']['value'] . "%'";
                $sql .= " OR `salary`.`pay_month` LIKE '" . $requestData['search']['value'] . "%'";
                $sql .= " OR `salary`.`earning_total` LIKE '" . $requestData['search']['value'] . "%'";
                $sql .= " OR `salary`.`deduction_total` LIKE '" . $requestData['search']['value'] . "%'";
                $sql .= " OR `salary`.`net_salary` LIKE '" . $requestData['search']['value'] . "%')";
            }

            // Get filtered count
            $query = mysqli_query($db, $sql);
            
            if (!$query) {
                echo json_encode([
                    "draw" => isset($requestData['draw']) ? intval($requestData['draw']) : 1,
                    "recordsTotal" => intval($totalData),
                    "recordsFiltered" => 0,
                    "data" => [],
                    "error" => "Filtered query failed: " . mysqli_error($db)
                ]);
                exit;
            }
            
            $totalFiltered = mysqli_num_rows($query);

            // Add ordering and limit
            $orderCol = isset($requestData['order'][0]['column']) ? $requestData['order'][0]['column'] : 0;
            $orderDir = isset($requestData['order'][0]['dir']) ? $requestData['order'][0]['dir'] : 'DESC';
            $start = isset($requestData['start']) ? $requestData['start'] : 0;
            $length = isset($requestData['length']) ? $requestData['length'] : 10;
            
            $sql .= " ORDER BY " . $columns[$orderCol] . " " . $orderDir . " LIMIT " . $start . " ," . $length . "";
            $query = mysqli_query($db, $sql);
            
            if (!$query) {
                echo json_encode([
                    "draw" => isset($requestData['draw']) ? intval($requestData['draw']) : 1,
                    "recordsTotal" => intval($totalData),
                    "recordsFiltered" => intval($totalFiltered),
                    "data" => [],
                    "error" => "Final query failed: " . mysqli_error($db)
                ]);
                exit;
            }

            $data = array();
            while ($row = mysqli_fetch_assoc($query)) {
                $nestedData = array();
                $nestedData[] = $row['emp_code'];
                $nestedData[] = $row['first_name'] . ' ' . $row['last_name'];
                $nestedData[] = $row['pay_month'];
                $nestedData[] = number_format($row['earning_total'], 2, '.', ',');
                $nestedData[] = number_format($row['deduction_total'], 2, '.', ',');
                $nestedData[] = number_format($row['net_salary'], 2, '.', ',');
                $nestedData[] = '<button type="button" class="btn btn-success btn-xs" onclick="openInNewTab(\'' . BASE_URL . 'payslips/' . $row['emp_code'] . '/' . str_replace(', ', '-', $row['pay_month']) . '/' . str_replace(', ', '-', $row['pay_month']) . '.pdf\');"><i class="fa fa-download"></i></button> <button type="button" class="btn btn-info btn-xs" onclick="sendPaySlipByMail(\'' . $row['emp_code'] . '\', \'' . $row['pay_month'] . '\');"><i class="fa fa-envelope"></i></button>';

                $data[] = $nestedData;
            }
        } else {
            // Employee view
            $columns = array(
                0 => 'pay_month',
                1 => 'earning_total',
                2 => 'deduction_total',
                3 => 'net_salary'
            );
            
            if (!isset($_SESSION['Admin_ID'])) {
                echo json_encode([
                    "draw" => isset($requestData['draw']) ? intval($requestData['draw']) : 1,
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => [],
                    "error" => "Session Admin_ID not set"
                ]);
                exit;
            }
            
            $empData = GetDataByIDAndType($_SESSION['Admin_ID'], $_SESSION['Login_Type']);
            
            if (!$empData || !isset($empData['emp_code'])) {
                echo json_encode([
                    "draw" => isset($requestData['draw']) ? intval($requestData['draw']) : 1,
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => [],
                    "error" => "Employee data not found"
                ]);
                exit;
            }
            
            // Get total count
            $sql = "SELECT `pay_month` FROM `" . DB_PREFIX . "salaries` WHERE `emp_code` = '" . $empData['emp_code'] . "'";
            $query = mysqli_query($db, $sql);
            
            if (!$query) {
                echo json_encode([
                    "draw" => isset($requestData['draw']) ? intval($requestData['draw']) : 1,
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => [],
                    "error" => "Query failed: " . mysqli_error($db)
                ]);
                exit;
            }
            
            $totalData = mysqli_num_rows($query);
            $totalFiltered = $totalData;

            // Build main query (removed GROUP BY to avoid MySQL strict mode issues)
            $sql = "SELECT 
                        emp.emp_code, 
                        emp.first_name, 
                        emp.last_name, 
                        salary.pay_month,
                        salary.earning_total,
                        salary.deduction_total,
                        salary.net_salary
                    FROM `" . DB_PREFIX . "employees` AS emp
                    INNER JOIN `" . DB_PREFIX . "salaries` AS salary ON emp.emp_code = salary.emp_code
                    WHERE salary.emp_code = '" . $empData['emp_code'] . "'";

            // Add search filter
            if (!empty($requestData['search']['value'])) {
                $sql .= " AND (`salary`.`pay_month` LIKE '" . $requestData['search']['value'] . "%'";
                $sql .= " OR `salary`.`earning_total` LIKE '" . $requestData['search']['value'] . "%'";
                $sql .= " OR `salary`.`deduction_total` LIKE '" . $requestData['search']['value'] . "%'";
                $sql .= " OR `salary`.`net_salary` LIKE '" . $requestData['search']['value'] . "%')";
            }

            // Get filtered count
            $query = mysqli_query($db, $sql);
            
            if (!$query) {
                echo json_encode([
                    "draw" => isset($requestData['draw']) ? intval($requestData['draw']) : 1,
                    "recordsTotal" => intval($totalData),
                    "recordsFiltered" => 0,
                    "data" => [],
                    "error" => "Filtered query failed: " . mysqli_error($db)
                ]);
                exit;
            }
            
            $totalFiltered = mysqli_num_rows($query);

            // Add ordering and limit
            $orderCol = isset($requestData['order'][0]['column']) ? $requestData['order'][0]['column'] : 0;
            $orderDir = isset($requestData['order'][0]['dir']) ? $requestData['order'][0]['dir'] : 'DESC';
            $start = isset($requestData['start']) ? $requestData['start'] : 0;
            $length = isset($requestData['length']) ? $requestData['length'] : 10;
            
            $sql .= " ORDER BY " . $columns[$orderCol] . " " . $orderDir . " LIMIT " . $start . " ," . $length . "";
            $query = mysqli_query($db, $sql);
            
            if (!$query) {
                echo json_encode([
                    "draw" => isset($requestData['draw']) ? intval($requestData['draw']) : 1,
                    "recordsTotal" => intval($totalData),
                    "recordsFiltered" => intval($totalFiltered),
                    "data" => [],
                    "error" => "Final query failed: " . mysqli_error($db)
                ]);
                exit;
            }

            $data = array();
            while ($row = mysqli_fetch_assoc($query)) {
                $nestedData = array();
                $nestedData[] = $row['pay_month'];
                $nestedData[] = number_format($row['earning_total'], 2, '.', ',');
                $nestedData[] = number_format($row['deduction_total'], 2, '.', ',');
                $nestedData[] = number_format($row['net_salary'], 2, '.', ',');
                // $nestedData[] = '<button type="button" class="btn btn-success btn-xs" onclick="openInNewTab(\'' . BASE_URL . 'payslips/' . $empData['emp_code'] . '/' . str_replace(', ', '-', $row['pay_month']) . '/' . str_replace(', ', '-', $row['pay_month']) . '.pdf\');"><i class="fa fa-download"></i></button>';

                $data[] = $nestedData;
            }
        }
        
        $json_data = array(
            "draw" => intval($requestData['draw']),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        );

        echo json_encode($json_data);
        
    } catch (Exception $e) {
        echo json_encode([
            "draw" => 1,
            "recordsTotal" => 0,
            "recordsFiltered" => 0,
            "data" => [],
            "error" => "Exception: " . $e->getMessage()
        ]);
    }
}
function AddNewEmployee() {
	$result = array();
	global $db;

	// Get form data
	$first_name = stripslashes($_POST['first_name']);
	$last_name = stripslashes($_POST['last_name']);
	$dob = stripslashes($_POST['dob']);
	$gender = stripslashes($_POST['gender']);
	$merital_status = stripslashes($_POST['merital_status']);
	$nationality = stripslashes($_POST['nationality']);
	$address = stripslashes($_POST['address']);
	$city = stripslashes($_POST['city']);
	$state = stripslashes($_POST['state']);
	$country = stripslashes($_POST['country']);
	$email = stripslashes($_POST['email']);
	$mobile = stripslashes($_POST['mobile']);
	$telephone = stripslashes($_POST['telephone']);
	$identity_doc = stripslashes($_POST['identity_doc']);
	$identity_no = stripslashes($_POST['identity_no']);
	$emp_type = stripslashes($_POST['emp_type']);
	$joining_date = stripslashes($_POST['joining_date']);
	$blood_group = stripslashes($_POST['blood_group']);
	$designation = stripslashes($_POST['designation']);
	$department = stripslashes($_POST['department']);
	$pan_no = stripslashes($_POST['pan_no']);
	$bank_name = stripslashes($_POST['bank_name']);
	$account_no = stripslashes($_POST['account_no']);
	$ifsc_code = stripslashes($_POST['ifsc_code']);
	$pf_account = stripslashes($_POST['pf_account']);
	$emp_password = stripslashes($_POST['emp_password']);
	$emp_password_conf = stripslashes($_POST['emp_password_conf']);

	// Validate required fields
	if (empty($first_name) || empty($last_name) || empty($dob) || empty($gender) || 
		empty($merital_status) || empty($nationality) || empty($address) || empty($city) || 
		empty($state) || empty($country) || empty($email) || empty($mobile) || 
		empty($identity_doc) || empty($identity_no) || empty($emp_type) || 
		empty($joining_date) || empty($blood_group) || empty($designation) || 
		empty($department) || empty($pan_no) || empty($bank_name) || 
		empty($account_no) || empty($ifsc_code) || empty($pf_account) || 
		empty($emp_password) || empty($emp_password_conf)) {
		
		$result['result'] = 'All fields are mandatory except Telephone and Photo.';
		$result['code'] = 2;
		echo json_encode($result);
		return;
	}

	// Check if passwords match
	if ($emp_password !== $emp_password_conf) {
		$result['result'] = 'Password and Confirm Password do not match.';
		$result['code'] = 3;
		echo json_encode($result);
		return;
	}

	// Check if email already exists
	$checkEmail = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "employees` WHERE `email` = '$email' LIMIT 1");
	if (mysqli_num_rows($checkEmail) > 0) {
		$result['result'] = 'Email already exists. Please use a different email.';
		$result['code'] = 4;
		echo json_encode($result);
		return;
	}

	// Generate employee code
	$getLastEmp = mysqli_query($db, "SELECT `emp_code` FROM `" . DB_PREFIX . "employees` ORDER BY `emp_id` DESC LIMIT 1");
	if (mysqli_num_rows($getLastEmp) > 0) {
		$lastEmpData = mysqli_fetch_assoc($getLastEmp);
		$lastCode = intval(substr($lastEmpData['emp_code'], 3)); // Assuming format EMP001
		$newCode = 'EMP' . str_pad($lastCode + 1, 3, '0', STR_PAD_LEFT);
	} else {
		$newCode = 'EMP001';
	}

	// Handle photo upload
	$photoPath = 'default.jpg'; // Default photo filename
	if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
		$allowed = array('jpg', 'jpeg', 'png', 'gif');
		$filename = $_FILES['photo']['name'];
		$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
		
		if (in_array($ext, $allowed)) {
			$uploadDir = dirname(dirname(__FILE__)) . '/photos/';
			if (!file_exists($uploadDir)) {
				mkdir($uploadDir, 0777, true);
			}
			
			$newFilename = $newCode . '_' . time() . '.' . $ext;
			$uploadPath = $uploadDir . $newFilename;
			
			if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)) {
				$photoPath = $newFilename;
			}
		}
	}

	// Hash password
	$hashedPassword = sha1($emp_password);

	// Insert employee
	$insertSQL = "INSERT INTO `" . DB_PREFIX . "employees` (
		`emp_code`, `first_name`, `last_name`, `dob`, `gender`, `merital_status`, 
		`nationality`, `address`, `city`, `state`, `country`, `email`, `mobile`, 
		`telephone`, `identity_doc`, `identity_no`, `emp_type`, `joining_date`, 
		`blood_group`, `designation`, `department`, `pan_no`, `bank_name`, 
		`account_no`, `ifsc_code`, `pf_account`, `photo`, `emp_password`, `created`
	) VALUES (
		'$newCode', '$first_name', '$last_name', '$dob', '$gender', '$merital_status',
		'$nationality', '$address', '$city', '$state', '$country', '$email', '$mobile',
		'$telephone', '$identity_doc', '$identity_no', '$emp_type', '$joining_date',
		'$blood_group', '$designation', '$department', '$pan_no', '$bank_name',
		'$account_no', '$ifsc_code', '$pf_account', '$photoPath', '$hashedPassword', NOW()
	)";

	$insertEmp = mysqli_query($db, $insertSQL);
	
	if ($insertEmp) {
		$result['result'] = 'Employee has been successfully added with code: ' . $newCode;
		$result['code'] = 0;
		$result['emp_code'] = $newCode;
	} else {
		$result['result'] = 'Something went wrong: ' . mysqli_error($db);
		$result['code'] = 1;
	}

	echo json_encode($result);
}




function LoadingEmployees() {
	global $db;
	$requestData = $_REQUEST;
	$columns = array(
		0 => 'emp_code',
		1 => 'first_name',
		2 => 'last_name',
		3 => 'email',
		4 => 'mobile',
		5 => 'identity_doc',
		6 => 'identity_no',
		7 => 'dob',
		8 => 'joining_date',
		9 => 'blood_group',
		10 => 'emp_type'
	);

	$sql  = "SELECT `emp_id` ";
	$sql .= " FROM `" . DB_PREFIX . "employees`";
	$query = mysqli_query($db, $sql);
	$totalData = mysqli_num_rows($query);
	$totalFiltered = $totalData;

	$sql  = "SELECT *";
	$sql .= " FROM `" . DB_PREFIX . "employees` WHERE 1 = 1";
	if ( !empty($requestData['search']['value']) ) {
		$sql .= " AND (`emp_id` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR CONCAT(TRIM(`first_name`), ' ', TRIM(`last_name`)) LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `email` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `mobile` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR CONCAT(TRIM(`identity_doc`), ' - ', TRIM(`identity_no`)) LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `dob` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `joining_date` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `blood_group` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `emp_type` LIKE '" . $requestData['search']['value'] . "%')";
	}
	$query = mysqli_query($db, $sql);
	$totalFiltered = mysqli_num_rows($query);
	$sql .= " ORDER BY " . $columns[$requestData['order'][0]['column']] . " " . $requestData['order'][0]['dir'] . " LIMIT " . $requestData['start'] . " ," . $requestData['length'] . "";
	$query = mysqli_query($db, $sql);

	$data = array();
	$i = 1 + $requestData['start'];
	while ( $row = mysqli_fetch_assoc($query) ) {
		$nestedData = array();
		$nestedData[] = $row["emp_code"];
		
		$nestedData[] =  $row["first_name"] . ' ' . $row["last_name"] ;
		$nestedData[] = $row["email"];
		$nestedData[] = $row["mobile"];
		$nestedData[] = $row["identity_doc"] . ' - ' . $row["identity_no"];
		$nestedData[] = $row["dob"];
		$nestedData[] = $row["joining_date"];
		$nestedData[] = strtoupper($row["blood_group"]);
		$nestedData[] = ucwords($row["emp_type"]);
		$data[] = $nestedData;
		$i++;
	}
	$json_data = array(
		"draw"            => intval($requestData['draw']),
		"recordsTotal"    => intval($totalData),
		"recordsFiltered" => intval($totalFiltered),
		"data"            => $data
	);

	echo json_encode($json_data);
}

function AssignPayheadsToEmployee() {
	$result = array();
	global $db;

	$payheads = isset($_POST['selected_payheads']) ? $_POST['selected_payheads'] : array();
	$default_salary = isset($_POST['pay_amounts']) ? $_POST['pay_amounts'] : array();
	$emp_code = mysqli_real_escape_string($db, $_POST['empcode']);
	$days_worked = isset($_POST['days_worked']) ? intval($_POST['days_worked']) : 30;
	
	// Validate days_worked
	if ($days_worked < 1 || $days_worked > 31) {
		$days_worked = 30;
	}
	
	$checkSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "pay_structure` WHERE `emp_code` = '$emp_code'");
	
	if ( $checkSQL ) {
		if ( !empty($payheads) && !empty($emp_code) ) {
			// Delete existing records
			mysqli_query($db, "DELETE FROM `" . DB_PREFIX . "pay_structure` WHERE `emp_code` = '$emp_code'");
			
			// Insert new records with days_worked
			foreach ( $payheads as $payhead ) {
				$payhead_id = intval($payhead);
				$salary_amount = !empty($default_salary[$payhead]) ? floatval($default_salary[$payhead]) : 0;
				
				$insertSQL = "INSERT INTO `" . DB_PREFIX . "pay_structure`
							  (`emp_code`, `payhead_id`, `default_salary`, `days_worked`) 
							  VALUES ('$emp_code', $payhead_id, $salary_amount, $days_worked)";
				
				mysqli_query($db, $insertSQL);
			}
			
			if ( mysqli_num_rows($checkSQL) == 0 ) {
				$result['result'] = 'Payheads are successfully assigned to employee with ' . $days_worked . ' working days.';
			} else {
				$result['result'] = 'Payheads are successfully re-assigned to employee with ' . $days_worked . ' working days.';
			}
			$result['code'] = 0;
		} else {
			$result['result'] = 'Please select payheads and employee to assign.';
			$result['code'] = 2;
		}
	} else {
		$result['result'] = 'Something went wrong, please try again.';
		$result['code'] = 1;
	}

	echo json_encode($result);
}


function LoadingPayheads() {
	global $db;
	$requestData = $_REQUEST;
	$columns = array(
		0 => 'payhead_id',
		1 => 'payhead_name',
		2 => 'payhead_desc',
		3 => 'payhead_type'
	);

	// Get total count
	$sql = "SELECT COUNT(*) as total FROM `" . DB_PREFIX . "payheads`";
	$query = mysqli_query($db, $sql);
	$totalRow = mysqli_fetch_assoc($query);
	$totalData = $totalRow['total'];
	$totalFiltered = $totalData;

	// Build main query
	$sql = "SELECT * FROM `" . DB_PREFIX . "payheads` WHERE 1=1";
	
	// Add search filter
	if (!empty($requestData['search']['value'])) {
		$search = mysqli_real_escape_string($db, $requestData['search']['value']);
		$sql .= " AND (payhead_id LIKE '%" . $search . "%'
				OR payhead_name LIKE '%" . $search . "%'
				OR payhead_desc LIKE '%" . $search . "%'
				OR payhead_type LIKE '%" . $search . "%')";
		
		// Get filtered count
		$countQuery = mysqli_query($db, $sql);
		$totalFiltered = mysqli_num_rows($countQuery);
	}

	// Add ordering and limit
	$orderColumn = isset($requestData['order'][0]['column']) ? $requestData['order'][0]['column'] : 0;
	$orderDir = isset($requestData['order'][0]['dir']) ? $requestData['order'][0]['dir'] : 'ASC';
	
	if ($orderColumn < count($columns)) {
		$sql .= " ORDER BY " . $columns[$orderColumn] . " " . $orderDir;
	}
	$sql .= " LIMIT " . intval($requestData['start']) . ", " . intval($requestData['length']);

	$query = mysqli_query($db, $sql);

	if (!$query) {
		echo json_encode([
			"draw" => intval($requestData['draw']),
			"recordsTotal" => 0,
			"recordsFiltered" => 0,
			"data" => [],
			"error" => mysqli_error($db)
		]);
		exit;
	}

	$data = array();
	$arr = 1 + intval($requestData['start']);
	while ($row = mysqli_fetch_assoc($query)) {
		$nestedData = array();
		$nestedData[] = $row["payhead_id"];
		$nestedData[] = $row["payhead_name"];
		$nestedData[] = $row["payhead_desc"];
		
		if ($row["payhead_type"] == 'earnings') {
			$nestedData[] = '<span class="label label-success">' . ucwords($row["payhead_type"]) . '</span>';
		} else {
			$nestedData[] = '<span class="label label-danger">' . ucwords($row["payhead_type"]) . '</span>';
		}
		
		$data[] = $nestedData;
		$arr++;
	}
	
	$json_data = array(
		"draw" => intval($requestData['draw']),
		"recordsTotal" => intval($totalData),
		"recordsFiltered" => intval($totalFiltered),
		"data" => $data
	);

	echo json_encode($json_data);
}
function InsertUpdatePayheads() {
	$result = array();
	global $db;

	$payhead_name = stripslashes($_POST['payhead_name']);
    $payhead_desc = stripslashes($_POST['payhead_desc']);
    $payhead_type = stripslashes($_POST['payhead_type']);
    if ( !empty($payhead_name) && !empty($payhead_desc) && !empty($payhead_type) ) {
	    if ( !empty($_POST['payhead_id']) ) {
	    	$payhead_id = addslashes($_POST['payhead_id']);
	    	$updatePayhead = mysqli_query($db, "UPDATE `" . DB_PREFIX . "payheads` SET `payhead_name` = '$payhead_name', `payhead_desc` = '$payhead_desc', `payhead_type` = '$payhead_type' WHERE `payhead_id` = $payhead_id");
		    if ( $updatePayhead ) {
		        $result['result'] = 'Payhead record has been successfully updated.';
		        $result['code'] = 0;
		    } else {
		    	$result['result'] = 'Something went wrong, please try again.';
		    	$result['code'] = 1;
		    }
	    } else {
	    	$insertPayhead = mysqli_query($db, "INSERT INTO `" . DB_PREFIX . "payheads`(`payhead_name`, `payhead_desc`, `payhead_type`) VALUES ('$payhead_name', '$payhead_desc', '$payhead_type')");
		    if ( $insertPayhead ) {
		        $result['result'] = 'Payhead record has been successfully inserted.';
		        $result['code'] = 0;
		    } else {
		    	$result['result'] = 'Something went wrong, please try again.';
		    	$result['code'] = 1;
		    }
		}
	} else {
		$result['result'] = 'Payhead details should not be blank.';
		$result['code'] = 2;
	}

	echo json_encode($result);
}

function GetPayheadByID() {
	$result = array();
	global $db;

	$id = $_POST['id'];
	$holiSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "payheads` WHERE `payhead_id` = $id LIMIT 0, 1");
	if ( $holiSQL ) {
		if ( mysqli_num_rows($holiSQL) == 1 ) {
			$result['result'] = mysqli_fetch_assoc($holiSQL);
			$result['code'] = 0;
		} else {
			$result['result'] = 'Payhead record is not found.';
			$result['code'] = 1;
		}
	} else {
		$result['result'] = 'Something went wrong, please try again.';
		$result['code'] = 2;
	}

	echo json_encode($result);
}

function DeletePayheadByID() {
	$result = array();
	global $db;

	$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
	if ($id <= 0) {
		$result['result'] = 'Invalid payhead id.';
		$result['code'] = 2;
		echo json_encode($result);
		return;
	}

	mysqli_begin_transaction($db);
	try {
		$deleteAssignSQL = mysqli_query($db, "DELETE FROM `" . DB_PREFIX . "pay_structure` WHERE `payhead_id` = $id");
		if (!$deleteAssignSQL) {
			throw new Exception(mysqli_error($db));
		}

		$deleteHeadSQL = mysqli_query($db, "DELETE FROM `" . DB_PREFIX . "payheads` WHERE `payhead_id` = $id");
		if (!$deleteHeadSQL) {
			throw new Exception(mysqli_error($db));
		}

		if (mysqli_affected_rows($db) < 1) {
			throw new Exception('Payhead record not found.');
		}

		mysqli_commit($db);
		$result['result'] = 'Payhead record is successfully deleted.';
		$result['code'] = 0;
	} catch (Exception $e) {
		mysqli_rollback($db);
		$result['result'] = 'Unable to delete payhead: ' . $e->getMessage();
		$result['code'] = 1;
	}

	echo json_encode($result);
}


function GetAllPayheadsExceptEmployeeHave() {
	$result = array();
	global $db;

	$emp_code = $_POST['emp_code'];
	$salarySQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "payheads` WHERE `payhead_id` NOT IN (SELECT `payhead_id` FROM `" . DB_PREFIX . "pay_structure` WHERE `emp_code` = '$emp_code')");
	if ( $salarySQL ) {
		if ( mysqli_num_rows($salarySQL) > 0 ) {
			while ( $data = mysqli_fetch_assoc($salarySQL) ) {
				$result['result'][] = $data;
			}
			$result['code'] = 0;
		} else {
			$result['result'] = 'Salary record is not found.';
			$result['code'] = 1;
		}
	} else {
		$result['result'] = 'Something went wrong, please try again.';
		$result['code'] = 2;
	}

	echo json_encode($result);
}

function GetEmployeePayheadsByID() {
	$result = array();
	global $db;

	$emp_code = mysqli_real_escape_string($db, $_POST['emp_code']);
	$salarySQL = mysqli_query($db, "SELECT 
									pay.*, 
									ps.default_salary,
									ps.days_worked
								FROM `" . DB_PREFIX . "pay_structure` AS ps
								INNER JOIN `" . DB_PREFIX . "payheads` AS pay 
									ON pay.payhead_id = ps.payhead_id
								WHERE ps.emp_code = '$emp_code'");
	if ( $salarySQL ) {
		if ( mysqli_num_rows($salarySQL) > 0 ) {
			while ( $data = mysqli_fetch_assoc($salarySQL) ) {
				$result['result'][] = $data;
			}
			$result['code'] = 0;
		} else {
			$result['result'] = 'Salary record is not found.';
			$result['code'] = 1;
		}
	} else {
		$result['result'] = 'Something went wrong, please try again.';
		$result['code'] = 2;
	}

	echo json_encode($result);
}

function GetEmployeeByID() {
	$result = array();
	global $db;

	$emp_code = $_POST['emp_code'];
	$empSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "employees` WHERE `emp_code` = '$emp_code' LIMIT 0, 1");
	if ( $empSQL ) {
		if ( mysqli_num_rows($empSQL) == 1 ) {
			$result['result'] = mysqli_fetch_assoc($empSQL);
			$result['code'] = 0;
		} else {
			$result['result'] = 'Employee record is not found.';
			$result['code'] = 1;
		}
	} else {
		$result['result'] = 'Something went wrong, please try again.';
		$result['code'] = 2;
	}

	echo json_encode($result);
}

function DeleteEmployeeByID() {
	$result = array();
	global $db;

	$emp_code = $_POST['emp_code'];
	$empSQL = mysqli_query($db, "DELETE FROM `" . DB_PREFIX . "employees` WHERE `emp_code` = '$emp_code'");
	if ( $empSQL ) {
		$result['result'] = 'Employee record is successfully deleted.';
		$result['code'] = 0;
	} else {
		$result['result'] = 'Something went wrong, please try again.';
		$result['code'] = 1;
	}

	echo json_encode($result);
}

function EditEmployeeDetailsByID() {
	$result = array();
	global $db;

	$emp_id = stripslashes($_POST['emp_id']);
    $first_name = stripslashes($_POST['first_name']);
    $last_name = stripslashes($_POST['last_name']);
    $dob = stripslashes($_POST['dob']);
    $gender = stripslashes($_POST['gender']);
    $merital_status = stripslashes($_POST['merital_status']);
    $nationality = stripslashes($_POST['nationality']);
    $address = stripslashes($_POST['address']);
    $city = stripslashes($_POST['city']);
    $state = stripslashes($_POST['state']);
    $country = stripslashes($_POST['country']);
    $email = stripslashes($_POST['email']);
    $mobile = stripslashes($_POST['mobile']);
    $telephone = stripslashes($_POST['telephone']);
    $identity_doc = stripslashes($_POST['identity_doc']);
    $identity_no = stripslashes($_POST['identity_no']);
    $emp_type = stripslashes($_POST['emp_type']);
    $joining_date = stripslashes($_POST['joining_date']);
    $blood_group = stripslashes($_POST['blood_group']);
    $designation = stripslashes($_POST['designation']);
    $department = stripslashes($_POST['department']);
    $pan_no = stripslashes($_POST['pan_no']);
    $bank_name = stripslashes($_POST['bank_name']);
    $account_no = stripslashes($_POST['account_no']);
    $ifsc_code = stripslashes($_POST['ifsc_code']);
    $pf_account = stripslashes($_POST['pf_account']);
    if ( !empty($first_name) && !empty($last_name) && !empty($dob) && !empty($gender) && !empty($merital_status) && !empty($nationality) && !empty($address) && !empty($city) && !empty($state) && !empty($country) && !empty($email) && !empty($mobile) && !empty($identity_doc) && !empty($identity_no) && !empty($emp_type) && !empty($joining_date) && !empty($blood_group) && !empty($designation) && !empty($department) && !empty($pan_no) && !empty($bank_name) && !empty($account_no) && !empty($ifsc_code) && !empty($pf_account) ) {
    	$updateEmp = mysqli_query($db, "UPDATE `" . DB_PREFIX . "employees` SET `first_name` = '$first_name', `last_name` = '$last_name', `dob` = '$dob', `gender` = '$gender', `merital_status` = '$merital_status', `nationality` = '$nationality', `address` = '$address', `city` = '$city', `state` = '$state', `country` = '$country', `email` = '$email', `mobile` = '$mobile', `telephone` = '$telephone', `identity_doc` = '$identity_doc', `identity_no` = '$identity_no', `emp_type` = '$emp_type', `joining_date` = '$joining_date', `blood_group` = '$blood_group', `designation` = '$designation', `department` = '$department', `pan_no` = '$pan_no', `bank_name` = '$bank_name', `account_no` = '$account_no', `ifsc_code` = '$ifsc_code', `pf_account` = '$pf_account' WHERE `emp_id` = $emp_id");
	    if ( $updateEmp ) {
	        $result['result'] = 'Employee details has been successfully updated.';
	        $result['code'] = 0;
	    } else {
	    	$result['result'] = 'Something went wrong, please try again.';
	    	$result['code'] = 1;
	    }
	} else {
		$result['result'] = 'All fields are mandatory except Telephone.';
		$result['code'] = 2;
	}

	echo json_encode($result);
}

function GeneratePaySlip() {
	global $mpdf, $db;
	$result = array();

	$emp_code = $_POST['emp_code'];
    $pay_month = $_POST['pay_month'];
    $earnings_heads = $_POST['earnings_heads'];
    $earnings_amounts = $_POST['earnings_amounts'];
    $deductions_heads = $_POST['deductions_heads'];
    $deductions_amounts = $_POST['deductions_amounts'];
    if ( !empty($emp_code) && !empty($pay_month) ) {
	    for ( $i = 0; $i < count($earnings_heads); $i++ ) {
	    	$checkSalSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "salaries` WHERE `emp_code` = '$emp_code' AND `payhead_name` = '" . $earnings_heads[$i] . "' AND `pay_month` = '$pay_month' AND `pay_type` = 'earnings' LIMIT 0, 1");
	    	if ( $checkSalSQL ) {
	    		if ( mysqli_num_rows($checkSalSQL) == 0 ) {
	    			mysqli_query($db, "INSERT INTO `" . DB_PREFIX . "salaries`(`emp_code`, `payhead_name`, `pay_amount`, `earning_total`, `deduction_total`, `net_salary`, `pay_type`, `pay_month`, `generate_date`) VALUES ('$emp_code', '" . $earnings_heads[$i] . "', " . number_format($earnings_amounts[$i], 2, '.', '') . ", " . number_format(array_sum($earnings_amounts), 2, '.', '') . ", " . number_format(array_sum($deductions_amounts), 2, '.', '') . ", " . number_format((array_sum($earnings_amounts) - array_sum($deductions_amounts)), 2, '.', '') . ", 'earnings', '$pay_month', '" . date('Y-m-d H:i:s') . "')");
	    		}
	    	}
	    }
	    for ( $i = 0; $i < count($deductions_heads); $i++ ) {
	    	$checkSalSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "salaries` WHERE `emp_code` = '$emp_code' AND `payhead_name` = '" . $deductions_heads[$i] . "' AND `pay_month` = '$pay_month' AND `pay_type` = 'deductions' LIMIT 0, 1");
	    	if ( $checkSalSQL ) {
	    		if ( mysqli_num_rows($checkSalSQL) == 0 ) {
	    			mysqli_query($db, "INSERT INTO `" . DB_PREFIX . "salaries`(`emp_code`, `payhead_name`, `pay_amount`, `earning_total`, `deduction_total`, `net_salary`, `pay_type`, `pay_month`, `generate_date`) VALUES ('$emp_code', '" . $deductions_heads[$i] . "', " . number_format($deductions_amounts[$i], 2, '.', '') . ", " . number_format(array_sum($earnings_amounts), 2, '.', '') . ", " . number_format(array_sum($deductions_amounts), 2, '.', '') . ", " . number_format((array_sum($earnings_amounts) - array_sum($deductions_amounts)), 2, '.', '') . ", 'deductions', '$pay_month', '" . date('Y-m-d H:i:s') . "')");
	    		}
	    	}
	    }
	    $empData = GetEmployeeDataByEmpCode($emp_code);
	    $empSalary = GetEmployeeSalaryByEmpCodeAndMonth($emp_code, $pay_month);
	    $empLeave = GetEmployeeLWPDataByEmpCodeAndMonth($emp_code, $pay_month);
	    $totalEarnings = 0;
		$totalDeductions = 0;
		$html = '<style>
		@page{margin:20px 20px;font-family:Arial;font-size:14px;}
    	.div_half{float:left;margin:0 0 30px 0;width:50%;}
    	.logo{width:250px;padding:0;}
    	.com_title{text-align:center;font-size:16px;margin:0;}
    	.reg_no{text-align:center;font-size:12px;margin:5px 0;}
    	.subject{text-align:center;font-size:20px;font-weight:bold;}
    	.emp_info{width:100%;margin:0 0 30px 0;}
    	.table{border:1px solid #ccc;margin:0 0 30px 0;}
    	.salary_info{width:100%;margin:0;}
    	.salary_info th,.salary_info td{border:1px solid #ccc;margin:0;padding:5px;vertical-align:middle;}
    	.net_payable{margin:0;color:#050;}
    	.in_word{text-align:right;font-size:12px;margin:5px 0;}
    	.signature{margin:0 0 30px 0;}
    	.signature strong{font-size:12px;padding:5px 0 0 0;border-top:1px solid #000;}
    	.com_info{font-size:12px;text-align:center;margin:0 0 30px 0;}
    	.noseal{text-align:center;font-size:11px;}
	    <.phpstyle>';
	    $html .= '<div class="div_half">';
	    $html .= '<img class="logo" src="' . BASE_URL . 'dist.phpimg.phplogo.png" alt="Wisely Online Services Private Limited" .php>';
	    $html .= '<.phpdiv>';
	    $html .= '<div class="div_half">';
	    $html .= '<h2 class="com_title">Wisely Online Services Private Limited<.phph2>';
	    $html .= '<p class="reg_no">Registration Number: 063838, Bangalore<.phpp>';
	    $html .= '<.phpdiv>';

	    $html .= '<p class="subject">Salary Slip for ' . $pay_month . '<.phpp>';

	    $html .= '<table class="emp_info">';
	    $html .= '<tr>';
	    $html .= '<td width="25%">Employee Code<.phptd>';
	    $html .= '<td width="25%">: ' . strtoupper($emp_code) . '<.phptd>';
	    $html .= '<td width="25%">Bank Name<.phptd>';
	    $html .= '<td width="25%">: ' . ucwords($empData['bank_name']) . '<.phptd>';
	    $html .= '<.phptr>';

	    $html .= '<tr>';
	    $html .= '<td>Employee Name<.phptd>';
	    $html .= '<td>: ' . ucwords($empData['first_name'] . ' ' . $empData['last_name']) . '<.phptd>';
	    $html .= '<td>Bank Account<.phptd>';
	    $html .= '<td>: ' . $empData['account_no'] . '<.phptd>';
	    $html .= '<.phptr>';

	    $html .= '<tr>';
	    $html .= '<td>Designation<.phptd>';
	    $html .= '<td>: ' . ucwords($empData['designation']) . '<.phptd>';
	    $html .= '<td>IFSC Code<.phptd>';
	    $html .= '<td>: ' . strtoupper($empData['ifsc_code']) . '<.phptd>';
	    $html .= '<.phptr>';

	    $html .= '<tr>';
	    $html .= '<td>Gender<.phptd>';
	    $html .= '<td>: ' . ucwords($empData['gender']) . '<.phptd>';
	    $html .= '<td>PAN<.phptd>';
	    $html .= '<td>: ' . strtoupper($empData['pan_no']) . '<.phptd>';
	    $html .= '<.phptr>';

	    $html .= '<tr>';
	    $html .= '<td>Location<.phptd>';
	    $html .= '<td>: ' . ucwords($empData['city']) . '<.phptd>';
	    $html .= '<td>PF Account<.phptd>';
	    $html .= '<td>: ' . strtoupper($empData['pf_account']) . '<.phptd>';
	    $html .= '<.phptr>';

	    $html .= '<tr>';
	    $html .= '<td>Department<.phptd>';
	    $html .= '<td>: ' . ucwords($empData['department']) . '<.phptd>';
	    $html .= '<td>Payable.phpWorking Days<.phptd>';
	    $html .= '<td>: ' . ($empLeave['workingDays'] - $empLeave['withoutPay']) . '.php' . $empLeave['workingDays'] . ' Days<.phptd>';
	    $html .= '<.phptr>';

	    $html .= '<tr>';
	    $html .= '<td>Date of Joining<.phptd>';
	    $html .= '<td>: ' . date('d-m-Y', strtotime($empData['joining_date'])) . '<.phptd>';
	    $html .= '<td>Taken.phpRemaining Leaves<.phptd>';
	    $html .= '<td>: ' . $empLeave['payLeaves'] . '.php' . ($empLeave['totalLeaves'] - $empLeave['payLeaves']) . ' Days<.phptd>';
	    $html .= '<.phptr>';
	    $html .= '<.phptable>';

		$html .= '<table class="table" cellspacing="0" cellpadding="0" width="100%">';
			$html .= '<thead>';
				$html .= '<tr>';
					$html .= '<th width="50%" valign="top">';
						$html .= '<table class="salary_info" cellspacing="0">';
							$html .= '<tr>';
								$html .= '<th align="left">Earnings<.phpth>';
								$html .= '<th width="110" align="right">Amount (Rwf)<.phpth>';
							$html .= '<.phptr>';
						$html .= '<.phptable>';
					$html .= '<.phpth>';
					$html .= '<th width="50%" valign="top">';
						$html .= '<table class="salary_info" cellspacing="0">';
							$html .= '<tr>';
								$html .= '<th align="left">Deductions<.phpth>';
								$html .= '<th width="110" align="right">Amount (Rwf)<.phpth>';
							$html .= '<.phptr>';
						$html .= '<.phptable>';
					$html .= '<.phpth>';
				$html .= '<.phptr>';
			$html .= '<.phpthead>';

			if ( !empty($empSalary) ) {
				$html .= '<tr>';
					$html .= '<td width="50%" valign="top">';
						$html .= '<table class="salary_info" cellspacing="0">';
						foreach ( $empSalary as $salary ) {
							if ( $salary['pay_type'] == 'earnings' ) {
								$totalEarnings += $salary['pay_amount'];
								$html .= '<tr>';
									$html .= '<td align="left">';
										$html .= $salary['payhead_name'];
									$html .= '<.phptd>';
									$html .= '<td width="110" align="right">';
										$html .= number_format($salary['pay_amount'], 2, '.', ',');
									$html .= '<.phptd>';
								$html .= '<.phptr>';
							}
						}
						$html .= '<.phptable>';
					$html .= '<.phptd>';

					$html .= '<td width="50%" valign="top">';
						$html .= '<table class="salary_info" cellspacing="0">';
						foreach ( $empSalary as $salary ) {
							if ( $salary['pay_type'] == 'deductions' ) {
								$totalDeductions += $salary['pay_amount'];
								$html .= '<tr>';
									$html .= '<td align="left">';
										$html .= $salary['payhead_name'];
									$html .= '<.phptd>';
									$html .= '<td width="110" align="right">';
										$html .= number_format($salary['pay_amount'], 2, '.', ',');
									$html .= '<.phptd>';
								$html .= '<.phptr>';
							}
						}
						$html .= '<.phptable>';
					$html .= '<.phptd>';
				$html .= '<.phptr>';
			} else {
				$html .= '<tr>';
					$html .= '<td colspan="2" width="100%">No payheads are assigned for this employee<.phptd>';
				$html .= '<.phptr>';
			}

			$html .= '<tr>';
				$html .= '<td width="50%" valign="top">';
					$html .= '<table class="salary_info" cellspacing="0">';
						$html .= '<tr>';
							$html .= '<td align="left">';
								$html .= '<strong>Total Earnings<.phpstrong>';
							$html .= '<.phptd>';
							$html .= '<td width="110" align="right">';
								$html .= '<strong>' . number_format($totalEarnings, 2, '.', ',') . '<.phpstrong>';
							$html .= '<.phptd>';
						$html .= '<.phptr>';
					$html .= '<.phptable>';
				$html .= '<.phptd>';
				$html .= '<td width="50%" valign="top">';
					$html .= '<table class="salary_info" cellspacing="0">';
						$html .= '<tr>';
							$html .= '<td align="left">';
								$html .= '<strong>Total Deductions<.phpstrong>';
							$html .= '<.phptd>';
							$html .= '<td width="110" align="right">';
								$html .= '<strong>' . number_format($totalDeductions, 2, '.', ',') . '<.phpstrong>';
							$html .= '<.phptd>';
						$html .= '<.phptr>';
					$html .= '<.phptable>';
				$html .= '<.phptd>';
			$html .= '<.phptr>';
		$html .= '<.phptable>';

		$html .= '<div class="div_half">';
			$html .= '<h3 class="net_payable">';
				$html .= 'Net Salary Payable: Rwf ' . number_format(($totalEarnings - $totalDeductions), 2, '.', ',');
			$html .= '<.phph3>';
		$html .= '<.phpdiv>';
		$html .= '<div class="div_half">';
			$html .= '<h3 class="net_payable">';
				$html .= '<p class="in_word">(In words: ' . ucfirst(ConvertNumberToWords(($totalEarnings - $totalDeductions))) . ')<.phpp>';
			$html .= '<.phph3>';
		$html .= '<.phpdiv>';

		$html .= '<div class="signature">';
			$html .= '<table class="emp_info">';
				$html .= '<thead>';
					$html .= '<tr>';
						$html .= '<td>Date: ' . date('d-m-Y') . '<.phptd>';
						$html .= '<th width="200">';
							$html .= '<img width="100" src="' . BASE_URL . 'dist.phpimg.phpsignature.png" alt="Nani Gopal Paul" .php><br .php>';
							$html .= '<strong>Nani Gopal Paul, Director<.phpstrong>';
						$html .= '<.phpth>';
					$html .= '<.phptr>';
				$html .= '<.phpthead>';
			$html .= '<.phptable>';
		$html .= '<.phpdiv>';

		$html .= '<p class="com_info">';
			$html .= 'No. 15, 20th Main, 100 Feet Road,<br.php>';
			$html .= '1st Phase, 2nd Stage, BTM Layout,<br.php>';
			$html .= 'Bangalore, 560076,<br.php>';
			$html .= 'Karnataka, INDIA<br.php>';
			$html .= 'www.wisely.co';
		$html .= '<.phpp>';
		$html .= '<p class="noseal"><small>Note: This is an electronically generated copy & therefore doesn’t require seal.<.phpsmall><.phpp>';

	    $mpdf->WriteHTML($html);
	    $pay_month = str_replace(', ', '-', $pay_month);
	    $payslip_path = dirname(dirname(__FILE__)) . '.phppayslips.php';
	    if ( ! file_exists($payslip_path . $emp_code . '.php') ) {
	    	mkdir($payslip_path . $emp_code, 0777);
	    }
	    if ( ! file_exists($payslip_path . $emp_code . '.php' . $pay_month . '.php') ) {
	    	mkdir($payslip_path . $emp_code . '.php' . $pay_month, 0777);
	    }
		$mpdf->Output($payslip_path . $emp_code . '.php' . $pay_month . '.php' . $pay_month . '.pdf', 'F');
    	$result['code'] = 0;
    	$_SESSION['PaySlipMsg'] = $pay_month . ' PaySlip has been successfully generated for ' . $emp_code . '.';
    } else {
    	$result['code'] = 1;
    	$result['result'] = 'Something went wrong, please try again.';
    }

	echo json_encode($result);
}

function SendPaySlipByMail() {
	$result = array();
	global $db;

	$emp_code = $_POST['emp_code'];
	$month 	  = $_POST['month'];
	$empData  = GetEmployeeDataByEmpCode($emp_code);
	if ( $empData ) {
		$empName  = $empData['first_name'] . ' ' . $empData['last_name'];
		$empEmail = $empData['email'];
		$subject  = 'PaySlip for ' . $month;
		$message  = '<p>Hi ' . $empData['first_name'] . '<.phpp>';
		$message .= '<p>Here is your attached Salary Slip for the period of ' . $month . '.<.phpp>';
		$message .= '<hr.php>';
		$message .= '<p>Thank You,<br.php>Wisely Online Services Private Limited<.phpp>';
		$attachment[0]['src'] = dirname(dirname(__FILE__)) . '.phppayslips.php' . $emp_code . '.php' . str_replace(', ', '-', $month) . '.php' . str_replace(', ', '-', $month) . '.pdf';
		$attachment[0]['name'] = str_replace(', ', '-', $month);
		$send = Send_Mail($subject, $message, $empName, $empEmail, FALSE, FALSE, FALSE, FALSE, $attachment);
		if ( $send == 0 ) {
			$result['code'] = 0;
			$result['result'] = 'PaySlip for ' . $month . ' has been successfully send to ' . $empName;
		} else {
			$result['code'] = 1;
			$result['result'] = 'PaySlip is not send, please try again.';
		}
	} else {
		$result['code'] = 2;
		$result['result'] = 'No such employee found.';
	}

	echo json_encode($result);
}

function EditProfileByID() {
	$result = array();
	global $db;

	if ( $_SESSION['Login_Type'] == 'admin' ) {
		$admin_id = $_SESSION['Admin_ID'];
		$admin_name = addslashes($_POST['admin_name']);
		$admin_email = addslashes($_POST['admin_email']);
		if ( !empty($admin_name) && !empty($admin_email) ) {
			$editSQL = mysqli_query($db, "UPDATE `" . DB_PREFIX . "admin` SET `admin_name` = '$admin_name', `admin_email` = '$admin_email' WHERE `admin_id` = $admin_id");
			if ( $editSQL ) {
				$result['code'] = 0;
				$result['result'] = 'Profile data has been successfully updated.';
			} else {
				$result['code'] = 1;
				$result['result'] = 'Something went wrong, please try again.';
			}
		} else {
			$result['code'] = 2;
			$result['result'] = 'All fields are mandatory.';
		}
	} else {
		$emp_id = stripslashes($_SESSION['Admin_ID']);
	    $first_name = stripslashes($_POST['first_name']);
	    $last_name = stripslashes($_POST['last_name']);
	    $dob = stripslashes($_POST['dob']);
	    $gender = stripslashes($_POST['gender']);
	    $merital_status = stripslashes($_POST['merital_status']);
	    $nationality = stripslashes($_POST['nationality']);
	    $address = stripslashes($_POST['address']);
	    $city = stripslashes($_POST['city']);
	    $state = stripslashes($_POST['state']);
	    $country = stripslashes($_POST['country']);
	    $email = stripslashes($_POST['email']);
	    $mobile = stripslashes($_POST['mobile']);
	    $telephone = stripslashes($_POST['telephone']);
	    $identity_doc = stripslashes($_POST['identity_doc']);
	    $identity_no = stripslashes($_POST['identity_no']);
	    $emp_type = stripslashes($_POST['emp_type']);
	    $joining_date = stripslashes($_POST['joining_date']);
	    $blood_group = stripslashes($_POST['blood_group']);
	    $designation = stripslashes($_POST['designation']);
	    $department = stripslashes($_POST['department']);
	    $pan_no = stripslashes($_POST['pan_no']);
	    $bank_name = stripslashes($_POST['bank_name']);
	    $account_no = stripslashes($_POST['account_no']);
	    $ifsc_code = stripslashes($_POST['ifsc_code']);
	    $pf_account = stripslashes($_POST['pf_account']);
	    if ( !empty($first_name) && !empty($last_name) && !empty($dob) && !empty($gender) && !empty($merital_status) && !empty($nationality) && !empty($address) && !empty($city) && !empty($state) && !empty($country) && !empty($email) && !empty($mobile) && !empty($identity_doc) && !empty($identity_no) && !empty($emp_type) && !empty($joining_date) && !empty($blood_group) && !empty($designation) && !empty($department) && !empty($pan_no) && !empty($bank_name) && !empty($account_no) && !empty($ifsc_code) && !empty($pf_account) ) {
	    	$updateEmp = mysqli_query($db, "UPDATE `" . DB_PREFIX . "employees` SET `first_name` = '$first_name', `last_name` = '$last_name', `dob` = '$dob', `gender` = '$gender', `merital_status` = '$merital_status', `nationality` = '$nationality', `address` = '$address', `city` = '$city', `state` = '$state', `country` = '$country', `email` = '$email', `mobile` = '$mobile', `telephone` = '$telephone', `identity_doc` = '$identity_doc', `identity_no` = '$identity_no', `emp_type` = '$emp_type', `joining_date` = '$joining_date', `blood_group` = '$blood_group', `designation` = '$designation', `department` = '$department', `pan_no` = '$pan_no', `bank_name` = '$bank_name', `account_no` = '$account_no', `ifsc_code` = '$ifsc_code', `pf_account` = '$pf_account' WHERE `emp_id` = $emp_id");
		    if ( $updateEmp ) {
		        $result['result'] = 'Profile data has been successfully updated.';
		        $result['code'] = 0;
		    } else {
		    	$result['result'] = 'Something went wrong, please try again.';
		    	$result['code'] = 1;
		    }
		} else {
			$result['result'] = 'All fields are mandatory except Telephone.';
			$result['code'] = 2;
		}
	}

	echo json_encode($result);
}

function EditLoginDataByID() {
	$result = array();
	global $db;

	if ( $_SESSION['Login_Type'] == 'admin' ) {
		$admin_id = $_SESSION['Admin_ID'];
		$admin_code = addslashes($_POST['admin_code']);
		$admin_password = addslashes($_POST['admin_password']);
		$admin_password_conf = addslashes($_POST['admin_password_conf']);
		if ( !empty($admin_code) && !empty($admin_password) && !empty($admin_password_conf) ) {
			if ( $admin_password == $admin_password_conf ) {
				$editSQL = mysqli_query($db, "UPDATE `" . DB_PREFIX . "admin` SET `admin_code` = '$admin_code', `admin_password` = '" . sha1($admin_password) . "' WHERE `admin_id` = $admin_id");
				if ( $editSQL ) {
					$result['code'] = 0;
					$result['result'] = 'Login data has been successfully updated.';
				} else {
					$result['code'] = 1;
					$result['result'] = 'Something went wrong, please try again.';
				}
			} else {
				$result['code'] = 2;
				$result['result'] = 'Confirm password does not match.';
			}
		} else {
			$result['code'] = 3;
			$result['result'] = 'All fields are mandatory.';
		}
	} else {
		$emp_id = $_SESSION['Admin_ID'];
		$old_password = addslashes($_POST['old_password']);
		$new_password = addslashes($_POST['new_password']);
		$password_conf = addslashes($_POST['password_conf']);
		if ( !empty($old_password) && !empty($new_password) && !empty($password_conf) ) {
			$checkPassSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "employees` WHERE `emp_id` = $emp_id");
			if ( $checkPassSQL ) {
				if ( mysqli_num_rows($checkPassSQL) == 1 ) {
					$passData = mysqli_fetch_assoc($checkPassSQL);
					if ( sha1($old_password) == $passData['emp_password'] ) {
						if ( $new_password == $password_conf ) {
							$editSQL = mysqli_query($db, "UPDATE `" . DB_PREFIX . "employees` SET `emp_password` = '" . sha1($new_password) . "' WHERE `emp_id` = $emp_id");
							if ( $editSQL ) {
								$result['code'] = 0;
								$result['result'] = 'Password has been successfully updated.';
							} else {
								$result['code'] = 1;
								$result['result'] = 'Something went wrong, please try again.';
							}
						} else {
							$result['code'] = 2;
							$result['result'] = 'Confirm password does not match.';
						}
					} else {
						$result['code'] = 3;
						$result['result'] = 'Entered wrong existing password.';
					}
				} else {
					$result['code'] = 4;
					$result['result'] = 'No such employee found.';
				}
			} else {
				$result['code'] = 5;
				$result['result'] = 'Something went wrong, please try again.';
			}
		} else {
			$result['code'] = 6;
			$result['result'] = 'All fields are mandatory.';
		}
	}

	echo json_encode($result);
}

function LoadingAllLeaves() {
	global $db;
	$empData = GetDataByIDAndType($_SESSION['Admin_ID'], $_SESSION['Login_Type']);
	$requestData = $_REQUEST;
	$columns = array(
		0 => 'leave_id',
		1 => 'emp_code',
		2 => 'leave_subject',
		3 => 'leave_dates',
		4 => 'leave_message',
		5 => 'leave_type',
		6 => 'leave_status'
	);

	$sql  = "SELECT `leave_id` ";
	$sql .= " FROM `" . DB_PREFIX . "leaves`";
	$query = mysqli_query($db, $sql);
	$totalData = mysqli_num_rows($query);
	$totalFiltered = $totalData;

	$sql  = "SELECT *";
	$sql .= " FROM `" . DB_PREFIX . "leaves` WHERE 1=1";
	if ( !empty($requestData['search']['value']) ) {
		$sql .= " AND (`leave_id` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `emp_code` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `leave_subject` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `leave_dates` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `leave_message` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `leave_type` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `leave_status` LIKE '" . $requestData['search']['value'] . "%')";
	}
	$query = mysqli_query($db, $sql);
	$totalFiltered = mysqli_num_rows($query);
	$sql .= " ORDER BY " . $columns[$requestData['order'][0]['column']] . " " . $requestData['order'][0]['dir'] . " LIMIT " . $requestData['start'] . " ," . $requestData['length'] . "";
	$query = mysqli_query($db, $sql);

	$data = array();
	$i = 1 + $requestData['start'];
	while ( $row = mysqli_fetch_assoc($query) ) {
		$nestedData = array();
		$nestedData[] = $row["leave_id"];
		$nestedData[] = '<a target="_blank" href="' . REG_URL . 'reports.php' . $row["emp_code"] . '.php">' . $row["emp_code"] . '</a>';
		$nestedData[] = $row["leave_subject"];
		$nestedData[] = $row["leave_dates"];
		$nestedData[] = $row["leave_message"];
		$nestedData[] = $row["leave_type"];
		if ( $row["leave_status"] == 'pending' ) {
			$nestedData[] = '<span class="label label-warning">' . ucwords($row["leave_status"]) . '</span>';
		} elseif ( $row['leave_status'] == 'approve' ) {
			$nestedData[] = '<span class="label label-success">' . ucwords($row["leave_status"]) . '</span>';
		} elseif ( $row['leave_status'] == 'reject' ) {
			$nestedData[] = '<span class="label label-danger">' . ucwords($row["leave_status"]) . '</span>';
		}
		$data[] = $nestedData;
		$i++;
	}
	$json_data = array(
		"draw"            => intval($requestData['draw']),
		"recordsTotal"    => intval($totalData),
		"recordsFiltered" => intval($totalFiltered),
		"data"            => $data
	);

	echo json_encode($json_data);
}

function LoadingMyLeaves() {
	global $db;
	$empData = GetDataByIDAndType($_SESSION['Admin_ID'], $_SESSION['Login_Type']);
	$requestData = $_REQUEST;
	$columns = array(
		0 => 'leave_id',
		1 => 'leave_subject',
		2 => 'leave_dates',
		3 => 'leave_message',
		4 => 'leave_type',
		5 => 'leave_status'
	);

	$sql  = "SELECT `leave_id` ";
	$sql .= " FROM `" . DB_PREFIX . "leaves` WHERE `emp_code` = '" . $empData['emp_code'] . "'";
	$query = mysqli_query($db, $sql);
	$totalData = mysqli_num_rows($query);
	$totalFiltered = $totalData;

	$sql  = "SELECT *";
	$sql .= " FROM `" . DB_PREFIX . "leaves` WHERE `emp_code` = '" . $empData['emp_code'] . "'";
	if ( !empty($requestData['search']['value']) ) {
		$sql .= " AND (`leave_id` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `leave_subject` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `leave_dates` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `leave_message` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `leave_type` LIKE '" . $requestData['search']['value'] . "%'";
		$sql .= " OR `leave_status` LIKE '" . $requestData['search']['value'] . "%')";
	}
	$query = mysqli_query($db, $sql);
	$totalFiltered = mysqli_num_rows($query);
	$sql .= " ORDER BY " . $columns[$requestData['order'][0]['column']] . " " . $requestData['order'][0]['dir'] . " LIMIT " . $requestData['start'] . " ," . $requestData['length'] . "";
	$query = mysqli_query($db, $sql);

	$data = array();
	$i = 1 + $requestData['start'];
	while ( $row = mysqli_fetch_assoc($query) ) {
		$nestedData = array();
		$nestedData[] = $row["leave_id"];
		$nestedData[] = $row["leave_subject"];
		$nestedData[] = $row["leave_dates"];
		$nestedData[] = $row["leave_message"];
		$nestedData[] = $row["leave_type"];
		if ( $row["leave_status"] == 'pending' ) {
			$nestedData[] = '<span class="label label-warning">' . ucwords($row["leave_status"]) . '<.phpspan>';
		} elseif ( $row['leave_status'] == 'approve' ) {
			$nestedData[] = '<span class="label label-success">' . ucwords($row["leave_status"]) . 'd<.phpspan>';
		} elseif ( $row['leave_status'] == 'reject' ) {
			$nestedData[] = '<span class="label label-danger">' . ucwords($row["leave_status"]) . 'ed<.phpspan>';
		}
		$data[] = $nestedData;
		$i++;
	}
	$json_data = array(
		"draw"            => intval($requestData['draw']),
		"recordsTotal"    => intval($totalData),
		"recordsFiltered" => intval($totalFiltered),
		"data"            => $data
	);

	echo json_encode($json_data);
}

function ApplyLeaveToAdminApproval() {
	$result = array();
	global $db;

	$adminData = GetAdminData(1);
	$empData   = GetDataByIDAndType($_SESSION['Admin_ID'], $_SESSION['Login_Type']);

	$leave_subject = addslashes($_POST['leave_subject']);
	$leave_dates   = addslashes($_POST['leave_dates']);
	$leave_message = addslashes($_POST['leave_message']);
	$leave_type    = addslashes($_POST['leave_type']);
	if ( !empty($leave_subject) && !empty($leave_dates) && !empty($leave_message) && !empty($leave_type) ) {
		$AppliedDates = '';
		if ( strpos($leave_dates, ',') !== false ) {
			$dates = explode(',', $leave_dates);
			foreach ( $dates as $date ) {
				$checkLeaveSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "leaves` WHERE `leave_dates` LIKE '%$date%' AND `emp_code` = '" . $empData['emp_code'] . "'");
				if ( $checkLeaveSQL ) {
					if ( mysqli_num_rows($checkLeaveSQL) > 0 ) {
						$AppliedDates .= $date . ', ';
					}
				}
			}
		}
		if ( empty($AppliedDates) ) {
			$leaveSQL = mysqli_query($db, "INSERT INTO `" . DB_PREFIX . "leaves` (`emp_code`, `leave_subject`, `leave_dates`, `leave_message`, `leave_type`, `apply_date`) VALUES('" . $empData['emp_code'] . "', '$leave_subject', '$leave_dates', '$leave_message', '$leave_type', '" . date('Y-m-d H:i:s') . "')");
			if ( $leaveSQL ) {
				$empName    = $empData['first_name'] . ' ' . $empData['last_name'];
				$empEmail   = $empData['email'];
				$adminEmail = $adminData['admin_email'];
				$subject 	= 'Leave Application: ' . $leave_subject;
				$message    = '<p>Employee: ' . $empName . ' (' . $empData['emp_code'] . ')' . '<.phpp>';
				$message   .= '<p>Leave Message: ' . $leave_message . '<.phpp>';
				$message   .= '<p>Leave Date(s): ' . $leave_dates . '<.phpp>';
				$message   .= '<p>Leave Type: ' . $leave_type . '<.phpp>';
				$message   .= '<hr.php>';
				$message   .= '<p>Please click on the buttons below or log into the admin area to get an action:<.phpp>';
				$message   .= '<form method="post" action="' . BASE_URL . 'ajax.php?case=ApproveLeaveApplication&id=' . mysqli_insert_id() . '" style="display:inline;">';
				$message   .= '<input type="hidden" name="id" value="' . mysqli_insert_id() . '" .php>';
				$message   .= '<button type="submit" style="background:green; border:1px solid green; color:white; padding:0 5px 3px; cursor:pointer; margin-right:15px;">Approve<.phpbutton>';
				$message   .= '<.phpform>';
				$message   .= '<form method="post" action="' . BASE_URL . 'ajax.php?case=RejectLeaveApplication&id=' . mysqli_insert_id() . '" style="display:inline;">';
				$message   .= '<input type="hidden" name="id" value="' . mysqli_insert_id() . '" .php>';
				$message   .= '<button type="submit" style="background:red; border:1px solid red; color:white; padding:0 5px 3px; cursor:pointer;">Reject<.phpbutton>';
				$message   .= '<.phpform>';
				$message   .= '<p style="font-size:85%;">After clicking the button, please click on OK and then Continue to make your action complete.<.phpp>';
				$message   .= '<hr.php>';
				$message   .= '<p>Thank You<br.php>' . $empName . '<.phpp>';
				$adminName 	= $adminData['admin_name'];
				$send = Send_Mail($subject, $message, $adminName, $adminEmail, $empName, $empEmail);
				if ( $send == 0 ) {
					$result['code'] = 0;
					$result['result'] = 'Leave Application has been successfully send to your employer through mail.';
				} else {
					$result['code'] = 1;
					$result['result'] = 'Notice: Leave Application not send through E-Mail, please try again.';
				}
			} else {
				$result['code'] = 1;
				$result['result'] = 'Something went wrong, please try again.';
			}
		} else {
			$alreadyDates = substr($AppliedDates, 0, -2);
			$result['code'] = 2;
			$result['result'] = 'You have already applied for leave on ' . $alreadyDates . '. Please change the leave dates.';
		}
	} else {
		$result['code'] = 3;
		$result['result'] = 'All fields are mandatory.';
	}

	echo json_encode($result);
}

function ApproveLeaveApplication() {
	$result = array();
	global $db;

	$leaveId = $_REQUEST['id'];
	$leaveSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "leaves` WHERE `leave_id` = $leaveId AND `leave_status` = 'pending' LIMIT 0, 1");
	if ( $leaveSQL ) {
		if ( mysqli_num_rows($leaveSQL) == 1 ) {
			$leaveData = mysqli_fetch_assoc($leaveSQL);
			$update = mysqli_query($db, "UPDATE `" . DB_PREFIX . "leaves` SET `leave_status` = 'approve' WHERE `leave_id` = $leaveId");
			if ( $update ) {
				$empData  = GetEmployeeDataByEmpCode($leaveData['emp_code']);
				if ( $empData ) {
					$empName  = $empData['first_name'] . ' ' . $empData['last_name'];
					$empEmail = $empData['email'];
					$subject  = 'Leave Application Approved';
					$message  = '<p>Hi ' . $empData['first_name'] . '<.phpp>';
					$message .= '<p>Your leave application is approved.<.phpp>';
					$message .= '<p>Application Details:<.phpp>';
					$message .= '<p>Subject: ' . $leaveData['leave_subject'] . '<.phpp>';
					$message .= '<p>Leave Date(s): ' . $leaveData['leave_dates'] . '<.phpp>';
					$message .= '<p>Message: ' . $leaveData['leave_message'] . '<.phpp>';
					$message .= '<p>Leave Type: ' . $leaveData['leave_type'] . '<.phpp>';
					$message .= '<p>Status: ' . ucwords($leaveData['leave_status']) . '<.phpp>';
					$message .= '<hr.php>';
					$message .= '<p>Thank You,<br.php>Wisely Online Services Private Limited<.phpp>';
					$send = Send_Mail($subject, $message, $empName, $empEmail);
					$result['code'] = 0;
					$result['result'] = ($send == 0)
						? 'Leave Application is successfully approved. An email notification was sent to the employee.'
						: 'Leave Application is successfully approved. Email notification could not be sent.';
				} else {
					$result['code'] = 2;
					$result['result'] = 'No such employee found.';
				}
			} else {
				$result['code'] = 1;
				$result['result'] = 'Something went wrong, please try again.';
			}
		} else {
			$result['code'] = 2;
			$result['result'] = 'This leave application is already verified.';
		}
	} else {
		$result['code'] = 3;
		$result['result'] = 'Something went wrong, please try again.';
	}

	echo json_encode($result);
}

function RejectLeaveApplication() {
	$result = array();
	global $db;

	$leaveId = $_REQUEST['id'];
	$leaveSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "leaves` WHERE `leave_id` = $leaveId AND `leave_status` = 'pending' LIMIT 0, 1");
	if ( $leaveSQL ) {
		if ( mysqli_num_rows($leaveSQL) == 1 ) {
			$leaveData = mysqli_fetch_assoc($leaveSQL);
			$update = mysqli_query($db, "UPDATE `" . DB_PREFIX . "leaves` SET `leave_status` = 'reject' WHERE `leave_id` = $leaveId");
			if ( $update ) {
				$empData  = GetEmployeeDataByEmpCode($leaveData['emp_code']);
				if ( $empData ) {
					$empName  = $empData['first_name'] . ' ' . $empData['last_name'];
					$empEmail = $empData['email'];
					$subject  = 'Leave Application Rejected';
					$message  = '<p>Hi ' . $empData['first_name'] . '<.phpp>';
					$message .= '<p>Your leave application is rejected.<.phpp>';
					$message .= '<p>Application Details:<.phpp>';
					$message .= '<p>Subject: ' . $leaveData['leave_subject'] . '<.phpp>';
					$message .= '<p>Leave Date(s): ' . $leaveData['leave_dates'] . '<.phpp>';
					$message .= '<p>Message: ' . $leaveData['leave_message'] . '<.phpp>';
					$message .= '<p>Leave Type: ' . $leaveData['leave_type'] . '<.phpp>';
					$message .= '<p>Status: ' . ucwords($leaveData['leave_status']) . '<.phpp>';
					$message .= '<hr.php>';
					$message .= '<p>Thank You,<br.php>Wisely Online Services Private Limited<.phpp>';
					$send = Send_Mail($subject, $message, $empName, $empEmail);
					$result['code'] = 0;
					$result['result'] = ($send == 0)
						? 'Leave Application is rejected. An email notification was sent to the employee.'
						: 'Leave Application is rejected. Email notification could not be sent.';
				} else {
					$result['code'] = 2;
					$result['result'] = 'No such employee found.';
				}
			} else {
				$result['code'] = 1;
				$result['result'] = 'Something went wrong, please try again.';
			}
		} else {
			$result['code'] = 2;
			$result['result'] = 'This leave application is already verified.';
		}
	} else {
		$result['code'] = 3;
		$result['result'] = 'Something went wrong, please try again.';
	}

	echo json_encode($result);
}
// Add these functions at the end of ajax/index.php

function LoadingAllEmployeeSalary() {
    global $db;
    $requestData = $_REQUEST;
    $columns = array(
        0 => 'emp_code',
        1 => 'first_name',
        2 => 'department',
        3 => 'designation'
    );

    // Get total count
    $sql = "SELECT COUNT(*) as total FROM `" . DB_PREFIX . "employees`";
    $query = mysqli_query($db, $sql);
    $totalRow = mysqli_fetch_assoc($query);
    $totalData = $totalRow['total'];
    $totalFiltered = $totalData;

    // Build main query with days_worked calculation
    $sql = "SELECT 
                emp.emp_code,
                emp.first_name,
                emp.last_name,
                emp.department,
                emp.designation,
                COALESCE(MAX(ps.days_worked), 30) as days_worked,
                COALESCE(
                    SUM(CASE 
                        WHEN pay.payhead_type = 'earnings' AND pay.payhead_id = 1 
                        THEN (ps.default_salary / 30) * ps.days_worked
                        WHEN pay.payhead_type = 'earnings' 
                        THEN ps.default_salary 
                        ELSE 0 
                    END), 0
                ) as total_earnings,
                COALESCE(SUM(CASE WHEN pay.payhead_type = 'deductions' THEN ps.default_salary ELSE 0 END), 0) as total_deductions
            FROM `" . DB_PREFIX . "employees` AS emp
            LEFT JOIN `" . DB_PREFIX . "pay_structure` AS ps ON emp.emp_code = ps.emp_code
            LEFT JOIN `" . DB_PREFIX . "payheads` AS pay ON ps.payhead_id = pay.payhead_id
            WHERE 1=1";

    // Add search filter
    if (!empty($requestData['search']['value'])) {
        $search = mysqli_real_escape_string($db, $requestData['search']['value']);
        $sql .= " AND (emp.emp_code LIKE '%" . $search . "%'
                OR emp.first_name LIKE '%" . $search . "%'
                OR emp.last_name LIKE '%" . $search . "%'
                OR emp.department LIKE '%" . $search . "%'
                OR emp.designation LIKE '%" . $search . "%')";
    }

    // Group by employee
    $sql .= " GROUP BY emp.emp_code, emp.first_name, emp.last_name, emp.department, emp.designation";

    // Get filtered count
    $countQuery = mysqli_query($db, "SELECT COUNT(*) as total FROM (" . $sql . ") as filtered");
    if ($countQuery) {
        $countRow = mysqli_fetch_assoc($countQuery);
        $totalFiltered = $countRow['total'];
    }

    // Add ordering and limit
    $orderColumn = isset($requestData['order'][0]['column']) ? $requestData['order'][0]['column'] : 0;
    $orderDir = isset($requestData['order'][0]['dir']) ? $requestData['order'][0]['dir'] : 'ASC';
    
    if ($orderColumn < count($columns)) {
        $sql .= " ORDER BY " . $columns[$orderColumn] . " " . $orderDir;
    }
    $sql .= " LIMIT " . intval($requestData['start']) . ", " . intval($requestData['length']);

    $query = mysqli_query($db, $sql);

    if (!$query) {
        echo json_encode([
            "draw" => intval($requestData['draw']),
            "recordsTotal" => 0,
            "recordsFiltered" => 0,
            "data" => [],
            "error" => mysqli_error($db)
        ]);
        exit;
    }

    $data = array();
    while ($row = mysqli_fetch_assoc($query)) {
        $nestedData = array();
        
        $nestedData[] = $row['emp_code'];
        $nestedData[] = $row['first_name'] . ' ' . $row['last_name'];
        $nestedData[] = ucwords($row['department']);
        $nestedData[] = ucwords($row['designation']);
        $nestedData[] = '<span class="text-success"><strong>Rwf ' . number_format($row['total_earnings'], 2, '.', ',') . '</strong></span>';
        $nestedData[] = '<span class="text-danger"><strong>Rwf ' . number_format($row['total_deductions'], 2, '.', ',') . '</strong></span>';
        $nestedData[] = '<span class="label label-info">' . $row['days_worked'] . ' days</span>';
        
        $net_salary = $row['total_earnings'] - $row['total_deductions'];
        $nestedData[] = '<span class="text-primary"><strong>Rwf ' . number_format($net_salary, 2, '.', ',') . '</strong></span>';
        
        $nestedData[] = '<button type="button" class="btn btn-info btn-xs viewSalaryDetails" data-empcode="' . $row['emp_code'] . '"><i class="fa fa-eye"></i> View Details</button>';
        
        $data[] = $nestedData;
    }

    $json_data = array(
        "draw" => intval($requestData['draw']),
        "recordsTotal" => intval($totalData),
        "recordsFiltered" => intval($totalFiltered),
        "data" => $data
    );

    echo json_encode($json_data);
}
function GetEmployeeSalaryDetails() {
    $result = array();
    global $db;

    $emp_code = mysqli_real_escape_string($db, $_POST['emp_code']);
    
    // Get employee info
    $empSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "employees` WHERE `emp_code` = '$emp_code' LIMIT 1");
    if (!$empSQL || mysqli_num_rows($empSQL) == 0) {
        $result['result'] = 'Employee not found.';
        $result['code'] = 1;
        echo json_encode($result);
        return;
    }
    
    $empData = mysqli_fetch_assoc($empSQL);
    
    // Get salary breakdown with days_worked
    $salarySQL = mysqli_query($db, "SELECT 
                                        pay.payhead_id,
                                        pay.payhead_name,
                                        pay.payhead_type,
                                        ps.default_salary,
                                        ps.days_worked
                                    FROM `" . DB_PREFIX . "pay_structure` AS ps
                                    INNER JOIN `" . DB_PREFIX . "payheads` AS pay ON ps.payhead_id = pay.payhead_id
                                    WHERE ps.emp_code = '$emp_code'
                                    ORDER BY pay.payhead_type DESC, pay.payhead_name ASC");
    
    $earnings = array();
    $deductions = array();
    $total_earnings = 0;
    $total_deductions = 0;
    $days_worked = 30; // Default value
    $basic_salary_id = 1; // Assuming payhead_id 1 is Basic Salary
    
    if ($salarySQL) {
        while ($row = mysqli_fetch_assoc($salarySQL)) {
            // Get days_worked from first record (should be same for all payheads of one employee)
            if (!isset($days_worked_set)) {
                $days_worked = !empty($row['days_worked']) ? $row['days_worked'] : 30;
                $days_worked_set = true;
            }
            
            $actual_amount = $row['default_salary'];
            
            // Calculate proportional amount for Basic Salary based on days worked
            if ($row['payhead_id'] == $basic_salary_id && $row['payhead_type'] == 'earnings') {
                $daily_rate = $row['default_salary'] / 30; // Assuming 30 days in a month
                $actual_amount = $daily_rate * $days_worked;
            }
            
            if ($row['payhead_type'] == 'earnings') {
                $earnings[] = array(
                    'name' => $row['payhead_name'],
                    'amount' => $actual_amount,
                    'is_basic' => ($row['payhead_id'] == $basic_salary_id)
                );
                $total_earnings += $actual_amount;
            } else {
                $deductions[] = array(
                    'name' => $row['payhead_name'],
                    'amount' => $actual_amount
                );
                $total_deductions += $actual_amount;
            }
        }
    }
    
    $result['code'] = 0;
    $result['employee'] = array(
        'emp_code' => $empData['emp_code'],
        'name' => $empData['first_name'] . ' ' . $empData['last_name'],
        'department' => $empData['department'],
        'designation' => $empData['designation'],
        'days_worked' => $days_worked
    );
    $result['earnings'] = $earnings;
    $result['deductions'] = $deductions;
    $result['total_earnings'] = $total_earnings;
    $result['total_deductions'] = $total_deductions;
    $result['net_salary'] = $total_earnings - $total_deductions;
    
    echo json_encode($result);
}
function GenerateSalaryForEmployee() {
    global $mpdf, $db;
    $result = array();

    $emp_code = mysqli_real_escape_string($db, $_POST['emp_code']);
    $pay_month = mysqli_real_escape_string($db, $_POST['salary_month']);
    
    if (empty($emp_code) || empty($pay_month)) {
        $result['result'] = 'Employee code and salary month are required.';
        $result['code'] = 2;
        echo json_encode($result);
        return;
    }
    
    // Check if salary already generated for this month
    $checkSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "salaries` WHERE `emp_code` = '$emp_code' AND `pay_month` = '$pay_month' LIMIT 1");
    if (mysqli_num_rows($checkSQL) > 0) {
        $result['result'] = 'Salary for ' . $pay_month . ' has already been generated for this employee.';
        $result['code'] = 3;
        echo json_encode($result);
        return;
    }
    
    // Get employee's payheads
    $payheadsSQL = mysqli_query($db, "SELECT 
                                        pay.payhead_id,
                                        pay.payhead_name,
                                        pay.payhead_type,
                                        ps.default_salary
                                    FROM `" . DB_PREFIX . "pay_structure` AS ps
                                    INNER JOIN `" . DB_PREFIX . "payheads` AS pay ON ps.payhead_id = pay.payhead_id
                                    WHERE ps.emp_code = '$emp_code'");
    
    if (!$payheadsSQL || mysqli_num_rows($payheadsSQL) == 0) {
        $result['result'] = 'No payheads assigned to this employee. Please assign payheads first.';
        $result['code'] = 4;
        echo json_encode($result);
        return;
    }
    
    $earnings_heads = array();
    $earnings_amounts = array();
    $deductions_heads = array();
    $deductions_amounts = array();
    
    while ($payhead = mysqli_fetch_assoc($payheadsSQL)) {
        if ($payhead['payhead_type'] == 'earnings') {
            $earnings_heads[] = $payhead['payhead_name'];
            $earnings_amounts[] = $payhead['default_salary'];
        } else {
            $deductions_heads[] = $payhead['payhead_name'];
            $deductions_amounts[] = $payhead['default_salary'];
        }
    }
    
    // Insert salary records
    for ($i = 0; $i < count($earnings_heads); $i++) {
        mysqli_query($db, "INSERT INTO `" . DB_PREFIX . "salaries`(`emp_code`, `payhead_name`, `pay_amount`, `earning_total`, `deduction_total`, `net_salary`, `pay_type`, `pay_month`, `generate_date`) VALUES ('$emp_code', '" . mysqli_real_escape_string($db, $earnings_heads[$i]) . "', " . $earnings_amounts[$i] . ", " . array_sum($earnings_amounts) . ", " . array_sum($deductions_amounts) . ", " . (array_sum($earnings_amounts) - array_sum($deductions_amounts)) . ", 'earnings', '$pay_month', '" . date('Y-m-d H:i:s') . "')");
    }
    
    for ($i = 0; $i < count($deductions_heads); $i++) {
        mysqli_query($db, "INSERT INTO `" . DB_PREFIX . "salaries`(`emp_code`, `payhead_name`, `pay_amount`, `earning_total`, `deduction_total`, `net_salary`, `pay_type`, `pay_month`, `generate_date`) VALUES ('$emp_code', '" . mysqli_real_escape_string($db, $deductions_heads[$i]) . "', " . $deductions_amounts[$i] . ", " . array_sum($earnings_amounts) . ", " . array_sum($deductions_amounts) . ", " . (array_sum($earnings_amounts) - array_sum($deductions_amounts)) . ", 'deductions', '$pay_month', '" . date('Y-m-d H:i:s') . "')");
    }
    
    $result['code'] = 0;
    $result['result'] = 'Salary for ' . $pay_month . ' has been successfully generated for employee ' . $emp_code . '.';
    
    echo json_encode($result);
}
function GetAllEmployees() {
    $result = array();
    global $db;

    $empSQL = mysqli_query($db, "SELECT `emp_id`, `emp_code`, `first_name`, `last_name` FROM `" . DB_PREFIX . "employees` ORDER BY `first_name` ASC");
    
    if ($empSQL) {
        if (mysqli_num_rows($empSQL) > 0) {
            while ($data = mysqli_fetch_assoc($empSQL)) {
                $result['result'][] = $data;
            }
            $result['code'] = 0;
        } else {
            $result['result'] = 'No employees found.';
            $result['code'] = 1;
        }
    } else {
        $result['result'] = 'Something went wrong, please try again.';
        $result['code'] = 2;
    }

    echo json_encode($result);
}

function AdminApplyLeave() {
    $result = array();
    global $db;

    $adminData = GetAdminData(1);
    
    $emp_code = mysqli_real_escape_string($db, $_POST['emp_code']);
    $leave_subject = mysqli_real_escape_string($db, $_POST['leave_subject']);
    $leave_dates = mysqli_real_escape_string($db, $_POST['leave_dates']);
    $leave_message = mysqli_real_escape_string($db, $_POST['leave_message']);
    $leave_type = mysqli_real_escape_string($db, $_POST['leave_type']);
    
    if (!empty($emp_code) && !empty($leave_subject) && !empty($leave_dates) && !empty($leave_message) && !empty($leave_type)) {
        
        // Get employee data
        $empSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "employees` WHERE `emp_code` = '$emp_code' LIMIT 1");
        
        if (!$empSQL || mysqli_num_rows($empSQL) == 0) {
            $result['result'] = 'Employee not found.';
            $result['code'] = 2;
            echo json_encode($result);
            return;
        }
        
        $empData = mysqli_fetch_assoc($empSQL);
        
        // Check if dates are already applied
        $AppliedDates = '';
        if (strpos($leave_dates, ',') !== false) {
            $dates = explode(',', $leave_dates);
            foreach ($dates as $date) {
                $date = trim($date);
                $checkLeaveSQL = mysqli_query($db, "SELECT * FROM `" . DB_PREFIX . "leaves` WHERE `leave_dates` LIKE '%$date%' AND `emp_code` = '$emp_code'");
                if ($checkLeaveSQL && mysqli_num_rows($checkLeaveSQL) > 0) {
                    $AppliedDates .= $date . ', ';
                }
            }
        }
        
        if (empty($AppliedDates)) {
            $leaveSQL = mysqli_query($db, "INSERT INTO `" . DB_PREFIX . "leaves` (`emp_code`, `leave_subject`, `leave_dates`, `leave_message`, `leave_type`, `leave_status`, `apply_date`) VALUES('$emp_code', '$leave_subject', '$leave_dates', '$leave_message', '$leave_type', 'pending', '" . date('Y-m-d H:i:s') . "')");
            
            if ($leaveSQL) {
                // Send email notification to employee
                $empName = $empData['first_name'] . ' ' . $empData['last_name'];
                $empEmail = $empData['email'];
                $subject = 'Leave Application Submitted';
                $message = '<p>Dear ' . $empData['first_name'] . ',</p>';
                $message .= '<p>A leave application has been submitted on your behalf by the administrator.</p>';
                $message .= '<p><strong>Leave Details:</strong></p>';
                $message .= '<ul>';
                $message .= '<li><strong>Subject:</strong> ' . $leave_subject . '</li>';
                $message .= '<li><strong>Leave Date(s):</strong> ' . $leave_dates . '</li>';
                $message .= '<li><strong>Leave Type:</strong> ' . $leave_type . '</li>';
                $message .= '<li><strong>Message:</strong> ' . $leave_message . '</li>';
                $message .= '<li><strong>Status:</strong> Pending Approval</li>';
                $message .= '</ul>';
                $message .= '<hr>';
                $message .= '<p>Thank You,<br>Payroll Management System</p>';
                
                // Send_Mail function call (if available)
                // Send_Mail($subject, $message, $empName, $empEmail);
                
                $result['code'] = 0;
                $result['result'] = 'Leave request has been successfully submitted for ' . $empName . ' (' . $emp_code . ').';
            } else {
                $result['code'] = 1;
                $result['result'] = 'Something went wrong, please try again. Error: ' . mysqli_error($db);
            }
        } else {
            $alreadyDates = substr($AppliedDates, 0, -2);
            $result['code'] = 2;
            $result['result'] = 'Employee has already applied for leave on ' . $alreadyDates . '. Please change the leave dates.';
        }
    } else {
        $result['code'] = 3;
        $result['result'] = 'All fields are mandatory.';
    }

    echo json_encode($result);
}
