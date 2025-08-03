<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Modules\Certificate\Entities\Certificate;
use Modules\Group\Entities\GroupModel;
use Modules\Unit\Entities\UnitModel;
use Modules\Board\Entities\Board;
use Modules\Role\Entities\RoleModel;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * This function is used to save the Image to desired path
 * @param Image
 * @return ImagePath
 */
function saveImage($image, $path, $reduce = false)
{
    if ($reduce != false) {
        $imageName = time() . bin2hex(random_bytes(5)) . '.jpg';
        $imagePath = public_path($path . '/' . $imageName);

        $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
        $manager->read($image)
            ->toJpeg(20)
            ->save($imagePath, 20);
        return url($path . '/' . $imageName);
    } else {
        $imageName = time() . bin2hex(random_bytes(5)) . '.' . $image->extension();
        $image->move(public_path($path), $imageName);
        return url($path . '/' . $imageName);
    }
}
// $imageName = time() . bin2hex(random_bytes(5)) . '.' . $image->extension();
// $destinationPath = public_path($path);

// if (!file_exists($destinationPath)) {
//     mkdir($destinationPath, 0755, true);
// }

// $fullImagePath = $destinationPath . '/' . $imageName;

// switch ($image->extension()) {
//     case 'jpeg':
//     case 'jpg':
//         $srcImage = imagecreatefromjpeg($image->getPathname());
//         break;
//     case 'png':
//         $srcImage = imagecreatefrompng($image->getPathname());
//         break;
//     case 'gif':
//         $srcImage = imagecreatefromgif($image->getPathname());
//         break;
//     default:
//         throw new Exception('Unsupported image type');
// }

// $width = imagesx($srcImage);
// $height = imagesy($srcImage);

// $newWidth = 800;
// $newHeight = ($height / $width) * $newWidth;

// if ($width <= $newWidth) {
//     $newWidth = $width;
//     $newHeight = $height;
// }

// $dstImage = imagecreatetruecolor($newWidth, $newHeight);

// if ($image->extension() === 'png' || $image->extension() === 'gif') {
//     imagealphablending($dstImage, false);
//     imagesavealpha($dstImage, true);
// }

// imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

// switch ($image->extension()) {
//     case 'jpeg':
//     case 'jpg':
//         imagejpeg($dstImage, $fullImagePath, 80);
//         break;
//     case 'png':
//         imagepng($dstImage, $fullImagePath, 8);
//         break;
//     case 'gif':
//         imagegif($dstImage, $fullImagePath);
//         break;
// }

// imagedestroy($srcImage);
// imagedestroy($dstImage);

// return url($path . '/' . $imageName);
// }


function saveImageJob($image, $path, $imageExitsPath = null)
{
    if ($imageExitsPath) {
        $imagePath = parse_url($imageExitsPath, PHP_URL_PATH);
        $absolutePath = public_path(ltrim($imagePath, '/'));
        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        }
    }

    $imageName = time() . bin2hex(random_bytes(5)) . '.' . $image->extension();
    $image->move(public_path($path), $imageName);
    return url($path . '/' . $imageName);
}

/**
 * Save a file to a specific path and return its public URL.
 *
 * @param \Illuminate\Http\UploadedFile $file The uploaded file instance.
 * @param string $path The directory path to save the file.
 * @return string The public URL of the saved file.
 */
function saveFile($file, $path)
{
    $fileName = time() . bin2hex(random_bytes(5)) . '.' . $file->extension();
    $file->move(public_path($path), $fileName);
    return url($path . '/' . $fileName);
}

function saveImageJobFile($file, $path, $FileExitsPath = null)
{
    if ($FileExitsPath) {
        $FilePath = parse_url($FileExitsPath, PHP_URL_PATH);
        $absolutePath = public_path(ltrim($FilePath, '/'));
        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        }
    }

    $fileName = time() . bin2hex(random_bytes(5)) . '.' . $file->extension();
    $file->move(public_path($path), $fileName);
    return url($path . '/' . $fileName);
}

function saveVideoFile($file, $path, $existingFilePath = null)
{

    if (!$file || !$file->isValid()) {
        return response()->json(['error' => 'Invalid or no file uploaded.'], 400);
    }

    if ($existingFilePath) {
        $filePath = parse_url($existingFilePath, PHP_URL_PATH);
        $absolutePath = public_path(ltrim($filePath, '/'));
        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        }
    }

    $fileName = time() . bin2hex(random_bytes(5)) . '.' . $file->getClientOriginalExtension();

    $file->move(public_path($path), $fileName);

    return url($path . '/' . $fileName);
}


function saveCompressedPdf($file, $path, $existingFilePath = null)
{
    if (!$file || !$file->isValid()) {
        return response()->json(['error' => 'Invalid or no file uploaded.'], 400);
    }

    if ($existingFilePath) {
        $filePath = parse_url($existingFilePath, PHP_URL_PATH);
        $absolutePath = public_path(ltrim($filePath, '/'));
        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        }
    }

    $fileName = time() . bin2hex(random_bytes(5)) . '.' . $file->getClientOriginalExtension();

    $file->move(public_path($path), $fileName);

    return url($path . '/' . $fileName);
}
/**
 * This function is used to save the Image to desired path
 * @param Image
 * @return ImagePath
 */
function saveStudentImage($image, $path)
{
    $manager = new ImageManager(new Driver());
    $resizeImage = $manager->read($image->getPathname());
    $imageName = time() . bin2hex(random_bytes(5)) . '.' . $image->extension();
    $fullImagePath = public_path($path) . '/' . $imageName;
    $resizeImage->save($fullImagePath, 0.5);
    return [
        'image_name' => $imageName,
        'url' => url($path . '/' . $imageName),
    ];
}

//format the date in 26-Apr-2021 9:02 am
function formatDateTime($date)
{
    return date('d-M-Y g:i a', strtotime($date));
}

//format the date in 26-Apr-2021
function formatDate($date)
{
    return date('d-M-Y', strtotime($date));
}

//format the date in 22-jul-2021
function dateTime12Hr($date)
{
    return date('h:i:s a d-M-Y', strtotime($date));
}

//check url is active or not
function isActive($url)
{
    if (Request::segment(1) == $url) {
        return 'active';
    } else {
        return 'no-class';
    }
}

//get Current date time
function getCurrenDateTime()
{
    return Carbon\Carbon::now()->toDateTimeString();
}
//get current date 2021-06-02 18:26:37
function currentDateTime($date)
{
    return Carbon\Carbon::now('d-M-Y g:i a', strtotime($date));
}
//get current month july 20121
function currentMonthYear($date)
{
    return Carbon\Carbon::now('F j, Y', strtotime($date));
}
//get time difference
function getTimeDifference($endTime, $startTime)
{
    $t1 = strtotime($endTime);
    $t2 = strtotime($startTime);
    $diff = $t1 - $t2;
    $hours = round($diff / (60 * 60), 2);
    return $hours / 2;
}

//convert the dateTime With 24 to 12 hours
function convertdt24To12($dt = "")
{
    return date("d-M-Y g:iA", strtotime($dt));
}

//get the difference of dateTime
function getdtDiffBetween($dt1 = "", $dt2 = "")
{
    $startTime = \Carbon\Carbon::parse($dt1);
    $endTime = \Carbon\Carbon::parse($dt2);

    $diffBetweenDt = $startTime->diff($endTime)->format('%H:%I:%S') . " Minutes";

    return $diffBetweenDt;
}

//get default profile pic
function profilePic()
{
    try {
        $profilePic = \Auth::user()->profile_pic;

        if (!$profilePic) {
            $profilePic = url('/User/default_profile_pic/avatar.png');
        }

        return $profilePic;
    } catch (Exception $e) {
        return redirect()->to(route('login'));
    }
}

//get configuration data
function getConfig($code = '')
{

    $configuration = [];
    $configuration = \Modules\Configurations\Entities\Configurations::where('config', $code)->select('value')->first();
    if (isset($configuration)) {
        $configuration = $configuration->toArray();
        return $configuration['value'];
    }
}

function getConfigYear()
{
    $c = \Modules\Configurations\Entities\Configurations::where('config', 'certificate_default_year')
        ->select('value')
        ->first();

    $year = preg_replace('/[^0-9]/', '', $c->value ?? '2024');
    return $year;
}


function getRoleName()
{
    $user = User::with('role')->where('id', auth()->user()->id)->firstOrFail();
    return $user['role']['name'];
}

function getGroupName()
{
    $roleType = User::with('role')->where('id', auth()->user()->id)->firstOrFail();
    switch ($roleType['role']['priority']) {
        case "0":
            return "All Access";
            break;
        case "1":
            return "Directorate Access";
            break;
        case "2":
            return "Training Access";
            break;
        case "3":
            $group = GroupModel::where('user_id', auth()->user()->id)->firstOrFail();
            return $group['group_name'];
            break;
        case "4":
            $unit = UnitModel::with('group')->where('user_id', auth()->user()->id)->firstOrFail();
            return $unit['unit_name'] . " | " . $unit['group']['group_name'];
            break;
        default:
            return "Unknown";
            break;
    }
}

/**
 * This function is used to get the certificates from the certificates table
 * @param Certificate_Type e.g A, B, C
 * @return JSON
 */

function getCertificates($type, $typeQuery = null)
{
    $userInfo = User::with('role')->where('id', auth()->user()->id)->firstOrFail();
    $rolePriority = $userInfo['role']['priority'];
    switch ($type) {
        case 'A':
            if ($typeQuery == true) {
                return getTheCertificatesQuery($rolePriority, $type);
            } else {
                return getTheCertificates($rolePriority, $type);
            }
            break;
        case 'B':
            if ($typeQuery == true) {
                return getTheCertificatesQuery($rolePriority, $type);
            } else {
                return getTheCertificates($rolePriority, $type);
            }
            break;
        case 'C':
            if ($typeQuery == true) {
                return getTheCertificatesQuery($rolePriority, $type);
            } else {
                return getTheCertificates($rolePriority, $type);
            }
            break;
        case 'ALL':
            if ($typeQuery == true) {
                return getTheCertificatesQuery($rolePriority, $type);
            } else {
                return getTheCertificates($rolePriority, $type);
            }
            break;
        default:
            return false;
            break;
    }
}

function getTheCertificates($rolePriority, $type)
{
    switch ($rolePriority) {
        case '0':
            return Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate'
            )->with('unit')->where('certificate_type', $type)->orderBy(DB::raw('ser'), 'ASC')->get();
            break;
        case '1':
            return Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate'
            )->with('unit')->where('certificate_type', $type)->orderBy(DB::raw('ser'), 'ASC')->get();
            break;
        case '2':
            return Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate'
            )->with('unit')->where('certificate_type', $type)->orderBy(DB::raw('ser'), 'ASC')->get();
            break;
        case '3':
            $group = GroupModel::where('user_id', auth()->user()->id)->firstOrFail();
            $units = UnitModel::where('group_id', $group['id'])->get();
            $certificate = [];
            foreach ($units as $items) {
                $certificates = Certificate::select(
                    'id',
                    'ser',
                    'name',
                    'regtl_number',
                    'unit_id',
                    'certificate_number',
                    'certificate_stage',
                    'image',
                    'grade',
                    'issue_with_certificate'
                )->where('unit_id', $items['id'])->where('certificate_type', $type)->with('unit')->orderBy(DB::raw('ser'), 'ASC')->get();
                foreach ($certificates as $newitems) {
                    $certificate[] = $newitems;
                }
            }
            return $certificate;
            break;
        case '4':
            $unit = UnitModel::where('user_id', auth()->user()->id)->firstOrFail();
            return Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate'
            )->where('unit_id', $unit['id'])->where('certificate_type', $type)->with('unit')->orderBy(DB::raw('ser'), 'ASC')->get();
            break;
    }
}

function getTheCertificatesQuery($rolePriority, $type)
{
    switch ($rolePriority) {
        case '0':
            $certificates = Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate',
                'certificate_type',
            )->with('unit')
                ->when($type != 'ALL', function ($query) use ($type) {
                    $query->where('certificate_type', $type);
                });
            return $certificates;
            break;
        case '1':
            $certificates = Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate',
                'certificate_type'
            )->with('unit')
                ->when($type != 'ALL', function ($query) use ($type) {
                    $query->where('certificate_type', $type);
                });
            return $certificates;
            break;
        case '2':
            $certificates = Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate',
                'certificate_type'
            )->with('unit')
                ->when($type != 'ALL', function ($query) use ($type) {
                    $query->where('certificate_type', $type);
                });
            return $certificates;
            break;
        case '3':
            $group = GroupModel::where('user_id', auth()->user()->id)->firstOrFail();
            $units = UnitModel::where('group_id', $group['id'])->get();
            $allUnits = [];
            foreach ($units as $unit) {
                $allUnits[] = $unit['id'];
            }
            $certificates = Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate',
                'certificate_type'
            )->whereIn('unit_id', $allUnits)->with('unit')
                ->when($type != 'ALL', function ($query) use ($type) {
                    $query->where('certificate_type', $type);
                });
            return $certificates;
            break;
        case '4':
            $unit = UnitModel::where('user_id', auth()->user()->id)->firstOrFail();
            $certificates = Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate',
                'certificate_type'
            )->where('unit_id', $unit['id'])->with('unit')
                ->when($type != 'ALL', function ($query) use ($type) {
                    $query->where('certificate_type', $type);
                });
            return $certificates;
            break;
        case '5':
            $board = Board::where('user_id', auth()->user()->id)->first();
            $units = UnitModel::whereIn('group_id', $board->groups()->allRelatedIds()->toArray())->pluck('id');
            $certificates = Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate',
                'certificate_type'
            )->whereIn('unit_id', $units)->with('unit')
                ->when($type != 'ALL', function ($query) use ($type) {
                    $query->where('certificate_type', $type);
                });
            return $certificates;
            break;
        case '6':
            $board = Board::where('user_id', auth()->user()->id)->first();
            $units = UnitModel::whereIn('group_id', $board->groups()->allRelatedIds()->toArray())->pluck('id');
            $certificates = Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate',
                'certificate_type'
            )->whereIn('unit_id', $units)->with('unit')
                ->when($type != 'ALL', function ($query) use ($type) {
                    $query->where('certificate_type', 'A');
                });
            return $certificates;
            break;
        case '7':
            $board = Board::where('user_id', auth()->user()->id)->first();
            $units = UnitModel::whereIn('group_id', $board->groups()->allRelatedIds()->toArray())->pluck('id');
            $certificates = Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate',
                'certificate_type'
            )->whereIn('unit_id', $units)->with('unit')
                ->when($type != 'ALL', function ($query) use ($type) {
                    $query->where('certificate_type', 'B');
                });
            return $certificates;
            break;
        case '8':
            $board = Board::where('user_id', auth()->user()->id)->first();
            $units = UnitModel::whereIn('group_id', $board->groups()->allRelatedIds()->toArray())->pluck('id');
            $certificates = Certificate::select(
                'id',
                'ser',
                'name',
                'regtl_number',
                'unit_id',
                'certificate_number',
                'certificate_stage',
                'image',
                'grade',
                'issue_with_certificate',
                'certificate_type'
            )->whereIn('unit_id', $units)->with('unit')
                ->when($type != 'ALL', function ($query) use ($type) {
                    $query->where('certificate_type', 'C');
                });
            return $certificates;
            break;
    }
}

function getCertificateStage($stage)
{
    switch ($stage) {
        case "certificate_at_third_year":
            return 'Third Year';
            break;
        case "certificate_at_second_year":
            return 'Second Year';
            break;
        case "certificate_at_first_year":
            return 'First Year';
            break;
        case "certificate_at_admit_card":
            return 'Admit Card';
            break;
        case "certificate_printed_check":
            return 'Printed Check';
            break;
        case "certificate_printed":
            return 'Printed';
            break;
        case "certificate_approved":
            return 'Approved';
            break;
        case "director_approval_pending":
            return 'At Directorate';
            break;
        case "training_final_approval_pending":
            return 'At Training Certificate Numbering';
            break;
        case "training_approval_pending":
            return 'At Trainig';
            break;
        case "certificate_created":
            return 'At Unit';
            break;
        case "certificate_unit_approved":
            return 'At Group';
            break;
        case 'certificate_unit_dummy_approve_pending':
            return 'At Unit Dummy Approval';
            break;
        case 'certificate_group_dummy_approve_pending':
            return 'At Group Dummy Approval';
            break;
    }
}

function getCertificateQuality($image, $preview = false)
{
    if ($preview === true) {
        $percent = '0.5';
    } else {
        $percent = getConfig('config_certificate_quality');
    }
    $image = base64_encode($image);
    $data = base64_decode($image);
    if ($percent == '1.0') {
        return 'data:image/jpeg;base64,' . base64_encode($data);
    }
    $im = imagecreatefromstring($data);
    $width = imagesx($im);
    $height = imagesy($im);
    $newwidth = $width * $percent;
    $newheight = $height * $percent;
    $thumb = imagecreatetruecolor($newwidth, $newheight);
    imagecopyresized($thumb, $im, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
    ob_start();
    imagejpeg($thumb);
    $img = ob_get_clean();
    //ob_end_clean();
    imagedestroy($thumb);
    return 'data:image/jpeg;base64,' . base64_encode($img);
}

function reCreateImage($image)
{
    if (exif_imagetype($image) == IMAGETYPE_JPEG) {
        $image = base64_encode(File::get($image));
        $exif = @exif_read_data('data:image/jpeg;base64,' . $image);
        if (isset($exif['Orientation']) && $exif['Orientation'] == 3) {
            $data = base64_decode($image);
            $image = imagecreatefromstring($data);
            $thumb = imagerotate($image, 180, 0);
            ob_start();
            imagejpeg($thumb);
            $img = ob_get_clean();
            imagedestroy($thumb);
            return 'data:image/jpeg;base64,' . base64_encode($img);
        } else {
            return 'data:image/jpeg;base64,' . $image;
        }
    }
    $image = base64_encode(File::get($image));
    return 'data:image/jpeg;base64,' . $image;
}

function convertToJpg($path)
{
    switch (exif_imagetype($path)) {
        case IMAGETYPE_PNG:
            $temp = imagecreatefrompng($path);
            break;
        case IMAGETYPE_JPEG:
            $temp = imagecreatefromjpeg($path);
            break;
        case IMAGETYPE_GIF:
            $temp = imagecreatefromgif($path);
            break;
        case IMAGETYPE_BMP:
            $temp = imagecreatefrombmp($path);
            break;
        default:
            $temp = imagecreatefromjpeg($path);
            break;
    }
    ob_start();
    imagejpeg($temp);
    $img = ob_get_clean();
    imagedestroy($temp);
    return base64_encode($img);
}

/**
 * This function checks if the user have access to particular route or not
 */

function checkAccess($route)
{
    if (is_array($route)) {
        $flag = false;
        foreach ($route as $singleRoute) {
            $roleId = auth()->user()->role_id;
            if (
                RoleModel::where([
                    'role_id' => $roleId,
                    'route_name' => $singleRoute,
                ])->first()
            ) {
                $flag = true;
            }
            if ($flag) {
                break;
            }
        }
        return $flag;
    } else {
        $roleId = auth()->user()->role_id;
        if (
            RoleModel::where([
                'role_id' => $roleId,
                'route_name' => $route,
            ])->first()
        ) {
            return true;
        }
    }
}

/**
 * This function is used to process the columns data for the DataTables
 */

function certificateDatatable($data)
{
    return \Yajra\Datatables\Datatables::of($data)
        ->addIndexColumn()
        ->editColumn('certificate_stage', function ($row) {
            return '<span class="badge bg-primary">' . getCertificateStage($row['certificate_stage']) . '</span>';
        })
        ->editColumn('certificate_number', function ($row) {
            if ($row['certificate_number'] != null) {
                return $row['certificate_number'];
            } else {
                return '<span class="badge bg-danger">Approval Pending</span>';
            }
        })
        ->editColumn('image', function ($row) {
            if ($row['image'] != null) {
                return '<img src="' . $row['image'] . '" width="50" height="50"/>';
            } else {
                return '<img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyAgMAAABjUWAiAAAADFBMVEXMzMyWlpbFxcWjo6NFhz+CAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAGUlEQVQokWNgGAV4QMKA8hpQeA/wqByRAACXdgUhLpugyAAAAABJRU5ErkJggg==" width="50" height="50"/>';
            }
        })
        ->editColumn('grade', function ($row) {
            return $row['grade'];
        })
        ->addColumn('alldownload', function ($row) {
            return '<input onchange="singleAction()" type="checkbox" name="multiDownload" value="' . $row['id'] . '" />';
        })
        ->addColumn('download', function ($row) {
            $downloadButtons = '';
            if (checkAccess('certificate.c.download')) {
                if ($row['certificate_stage'] == 'certificate_approved' || $row['certificate_stage'] == 'certificate_third_year' || $row['certificate_stage'] == 'certificate_printed') {
                    $downloadButtons .= '<a target="_blank" class="edit-role btn btn-primary btn-sm" href="' . route('certificate.c.download', $row['id']) . '" title="Download Certificate"><i class="fa fa-download" aria-hidden="true"></i></a>';
                    if (checkAccess('certificate.c.duplicate.download')) {
                        $downloadButtons .= '<a target="_blank" class="edit-role btn btn-danger btn-sm ms-2" href="' . route('certificate.c.duplicate.download', $row['id']) . '" title="Download Certificate"><i class="fa fa-download" aria-hidden="true"></i></a>';
                    }
                }
            }
            if (checkAccess('certificate.c.download.admitcard')) {
                if ($row->admitCard()->exists()) {
                    if (checkAccess('certificate.c.download.admitcard')) {
                        $downloadButtons .= '<a target="_blank" class="edit-role btn btn-danger btn-sm ms-2" href="' . route('certificate.c.download.admitcard', $row['id']) . '" title="Download Admit Card"><i class="fa fa-file" aria-hidden="true"></i></a>';
                    }
                }
            }
            if (checkAccess('certificate.c.download.camp')) {
                if ($row->campCertificateNumber()->exists()) {
                    if (checkAccess('certificate.c.download.camp')) {
                        $downloadButtons .= '<a target="_blank" class="edit-role btn btn-danger btn-sm ms-2" href="' . route('certificate.c.download.camp', $row['id']) . '" title="Download Camp"><i class="fa fa-file" aria-hidden="true"></i></a>';
                    }
                }
            }
            return $downloadButtons;
        })
        ->addColumn('action', function ($row) {
            $actions = "";
            if (checkAccess('certificate.c.show')) {
                $actions .= '<a class="edit-role btn btn-primary btn-sm m-1" href="' . route('certificate.c.show', $row['id']) . '"><i class="fa fa-eye" aria-hidden="true" title="View Certificate"></i></a>';
            }
            if (checkAccess('certificate.c.edit') && certificateIsEditable($row)) {
                $actions .= '<a class="edit-role btn btn-primary btn-sm m-1" href="' . route('certificate.c.edit', $row['id']) . '"><i class="fa fa-fw" aria-hidden="true" title="Edit Certificate"></i></a>';
            }
            if (checkAccess('certificate.c.destroy')) {
                $actions .= '<a class="delete-role btn btn-danger btn-sm delete-reward m-1" href="javascript:void(0)" id="' . $row['id'] . '"><i class="fa fa-fw" aria-hidden="true" title="Delete Certificate"></i></a>';
            }
            return $actions;
        })
        ->rawColumns(['alldownload', 'download', 'action', 'certificate_stage', 'certificate_number', 'image', 'grade'])
        ->make(true);
}

/**
 * This function is used to check if the certificate is editable
 */
function certificateIsEditable($certificate)
{
    $userInfo = User::with('role')->where('id', auth()->user()->id)->firstOrFail();
    $rolePriority = $userInfo['role']['priority'];
    switch ($rolePriority) {
        case '0':
            return true;
            break;
        case '1':
            $accessible = ['director_approval_pending'];
            if (in_array($certificate['certificate_stage'], $accessible)) {
                return true;
            } else {
                return false;
            }
        case '2':
            $accessible = ['training_final_approval_pending', 'training_approval_pending'];
            if (in_array($certificate['certificate_stage'], $accessible)) {
                return true;
            } else {
                return false;
            }
        case '3':
            $accessible = ['certificate_unit_approved', 'group_approval_pending'];
            if (in_array($certificate['certificate_stage'], $accessible)) {
                return true;
            } else {
                return false;
            }
        case '4':
            $accessible = ['certificate_created', 'certificate_at_admit_card', 'certificate_at_first_year', 'certificate_at_second_year', 'certificate_at_third_year'];
            if (in_array($certificate['certificate_stage'], $accessible)) {
                return true;
            } else {
                return false;
            }
        case '5':
            return true;
            break;
        case '6':
            return true;
            break;
        case '7':
            return true;
            break;
        case '8':
            return true;
            break;
    }
}

/**
 * This function is used to convert the Grades
 * e.g: AYE: A, BEE: B, CEE: C
 */

function convertGrade($grade)
{
    switch ($grade) {
        case 'AYE':
            return 'A';
            break;
        case 'BEE':
            return 'B';
            break;
        case 'CEE':
            return 'C';
            break;
        default:
            return $grade;
            break;
    }
}

/**
 * This function is used to process the date during the certificate import
 */

function processDateForImport($date)
{
    if (empty($date)) {
        return null;
    }
    $formats = [
        'y',
        'Y',
        'm-Y',
        'M-Y',
        'M-y',
        'd-m-y',
        'd-m-Y',
        'd-M-Y',
        'd-M-y',
        'F-y',
        'd-F-Y',
        'd-F-y',
    ];
    $date = str_replace(' ', '-', trim($date));
    foreach ($formats as $format) {
        if (date_create_from_format($format, $date)) {
            return formatTheDate($date, $format);
        }
    }
    return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float) $date)->format('d-m-Y');
}

function formatTheDate($date, $format)
{
    $dateArray = date_parse_from_format($format, $date);
    $fullDate = '';
    $day = empty($dateArray['day']) ? '01' : $dateArray['day'];
    $month = empty($dateArray['month']) ? '01' : $dateArray['month'];
    $year = (strlen($dateArray['year']) == 4) ? $dateArray['year'] : '20' . $dateArray['year'];
    return sprintf('%02d-%02d-%04d', $day, $month, $year);
}

/**
 * This function is used to get the gender e.g SD/SW from the given string
 */
function getGender($reg)
{
    if (strpos($reg, 'SD')) {
        return 'SD';
    } elseif (strpos($reg, 'SW')) {
        return 'SW';
    } elseif (strpos($reg, 'JD')) {
        return 'JD';
    } elseif (strpos($reg, 'JW')) {
        return 'JW';
    } else {
        return 'NA';
    }
}

/**
 * this function is used to calculategrade for A certificate
 *
 * @param array $row
 * @return string
 */
function calculateGradeForA(array $row): string
{
    if ($row['exam_year'] == '2024') {

        if (!isset($row['exam_attendance_present_absent'])) {
            return 'NA';
        }

        if (isset($row['exam_attendance_present_absent'])) {
            $examAttedance = strtoupper($row['exam_attendance_present_absent']);
            if ($examAttedance == 'ABSENT' || $examAttedance == 'NA') {
                return 'NA';
            }
        }

        if (isset($row['paper_1_drill_practical_80'])) {
            $paper1DrillTotal = (float) $row['paper_1_drill_written_0'] + (float) $row['paper_1_drill_practical_80'];
            $paper1DrillTotalPercentage = ($paper1DrillTotal / 80) * 100;

            $paper2wtTotal = (float) $row['paper_2_wt_written_35'] + (float) $row['paper_2_wt_practical_30'];
            $paper2wtTotalPercentage = ($paper2wtTotal / 65) * 100;

            $paper3miscWritten = (float) $row['paper_3_misc_written_205'];
            $paper3miscWrittenPercentage = ($paper3miscWritten / 205) * 100;

            $paper4splSubjectTotal = (float) $row['paper_4_spl_subjects_written_110'] + (float) $row['paper_4_spl_subjects_practical_40'];
            $paper4splSubjectTotalPercentage = ($paper4splSubjectTotal / 150) * 100;

            if ($row['bonus_marks_obtained_max_50'] > 50) {
                $bonusMarks = 50;
            } else {
                $bonusMarks = $row['bonus_marks_obtained_max_50'];
            }

            $finalMarksObtained = $paper1DrillTotal + $paper2wtTotal + $paper3miscWritten + $paper4splSubjectTotal + (float) $bonusMarks;
            if ($finalMarksObtained > 500) {
                $finalMarksObtained = 500;
            }
            $finalMarksObtainedTotalPercentage = ($finalMarksObtained / 500) * 100;

            if ($paper1DrillTotalPercentage < 33 || $paper2wtTotalPercentage < 33 || $paper3miscWrittenPercentage < 33 || $paper4splSubjectTotalPercentage < 33 || $finalMarksObtained < 33) {
                return 'FAIL';
            }
        } else {
            return 'NA';
        }

        return GetGrading($finalMarksObtainedTotalPercentage);
    }
}


/**
 * this function is used to calculategrade for b certificate
 *
 * @param array $row
 * @return string
 */
function calculateGradeForB(array $row): string
{
    if ($row['exam_year'] == '2024') {

        if (!isset($row['exam_attendance_present_absent'])) {
            return 'NA';
        }

        if (isset($row['exam_attendance_present_absent'])) {
            $examAttedance = strtoupper($row['exam_attendance_present_absent']);
            if ($examAttedance == 'ABSENT' || $examAttedance == 'NA') {
                return 'NA';
            }
        }

        if (isset($row['paper_1_drill_practical_80'])) {
            $paper1DrillTotal = (float) $row['paper_1_drill_written_0'] + (float) $row['paper_1_drill_practical_80'];
            $paper1DrillTotalPercentage = ($paper1DrillTotal / 80) * 100;

            $paper2wtTotal = (float) $row['paper_2_wt_written_30'] + (float) $row['paper_2_wt_practical_30'];
            $paper2wtTotalPercentage = ($paper2wtTotal / 60) * 100;

            $paper3miscWritten = (float) $row['paper_3_misc_written_210'];
            $paper3miscWrittenPercentage = ($paper3miscWritten / 210) * 100;

            $paper4splSubjectTotal = (float) $row['paper_4_spl_subjects_written_110'] + (float) $row['paper_4_spl_subjects_practical_40'];
            $paper4splSubjectTotalPercentage = ($paper4splSubjectTotal / 150) * 100;

            if ($row['bonus_marks_obtained_max_50'] > 50) {
                $bonusMarks = 50;
            } else {
                $bonusMarks = $row['bonus_marks_obtained_max_50'];
            }

            $finalMarksObtained = $paper1DrillTotal + $paper2wtTotal + $paper3miscWritten + $paper4splSubjectTotal + (float) $bonusMarks;
            if ($finalMarksObtained > 500) {
                $finalMarksObtained = 500;
            }
            $finalMarksObtainedTotalPercentage = ($finalMarksObtained / 500) * 100;

            if ($paper1DrillTotalPercentage < 33 || $paper2wtTotalPercentage < 33 || $paper3miscWrittenPercentage < 33 || $paper4splSubjectTotalPercentage < 33 || $finalMarksObtained < 33) {
                return 'FAIL';
            }
        } else {
            return 'NA';
        }

        return GetGrading($finalMarksObtainedTotalPercentage);
    }
}


/**
 * this function is used to calculategrade for and b certificate
 *
 * @param array $row
 * @return string
 */
function calculateGradeForC(array $row): string
{
    if ($row['exam_year'] == '2024') {

        if (!isset($row['exam_attendance_present_absent'])) {
            return 'NA';
        }

        if (isset($row['exam_attendance_present_absent'])) {
            $examAttedance = strtoupper($row['exam_attendance_present_absent']);
            if ($examAttedance == 'ABSENT' || $examAttedance == 'NA') {
                return 'NA';
            }
        }

        if (isset($row['paper_1_drill_practical_50'])) {
            $paper1DrillTotal = (float) $row['paper_1_drill_written_0'] + (float) $row['paper_1_drill_practical_50'];
            $paper1DrillTotalPercentage = ($paper1DrillTotal / 50) * 100;

            $paper2wtTotal = (float) $row['paper_2_wt_written_10'] + (float) $row['paper_2_wt_practical_60'];
            $paper2wtTotalPercentage = ($paper2wtTotal / 70) * 100;

            $paper3miscWritten = (float) $row['paper_3_misc_written_230'];
            $paper3miscWrittenPercentage = ($paper3miscWritten / 230) * 100;

            $paper4splSubjectTotal = (float) $row['paper_4_spl_subjects_written_110'] + (float) $row['paper_4_spl_subjects_practical_40'];
            $paper4splSubjectTotalPercentage = ($paper4splSubjectTotal / 150) * 100;

            if ($row['bonus_marks_obtained_max_50'] > 50) {
                $bonusMarks = 50;
            } else {
                $bonusMarks = $row['bonus_marks_obtained_max_50'];
            }

            $finalMarksObtained = $paper1DrillTotal + $paper2wtTotal + $paper3miscWritten + $paper4splSubjectTotal + (float) $bonusMarks;
            if ($finalMarksObtained > 500) {
                $finalMarksObtained = 500;
            }
            $finalMarksObtainedTotalPercentage = ($finalMarksObtained / 500) * 100;

            if ($paper1DrillTotalPercentage < 33 || $paper2wtTotalPercentage < 33 || $paper3miscWrittenPercentage < 33 || $paper4splSubjectTotalPercentage < 33 || $finalMarksObtained < 33) {
                return 'FAIL';
            }

            return GetGrading($finalMarksObtainedTotalPercentage);
        } else {
            return 'FAIL';
        }
    }
}

function GetGrading($finalMarksObtainedTotalPercentage)
{
    if ($finalMarksObtainedTotalPercentage >= 70) {
        return 'AYE';
    } else if ($finalMarksObtainedTotalPercentage >= 55 && $finalMarksObtainedTotalPercentage < 70) {
        return 'BEE';
    } else if ($finalMarksObtainedTotalPercentage >= 33 && $finalMarksObtainedTotalPercentage < 55) {
        return 'CEE';
    } else {
        return 'FAIL';
    }
}

/**
 * return the response as per the request behaviour
 * @param array $params
 * @param object $e
 * @return  json message
 */
function responseMessage(array $params = [], $e = '')
{
    if ($e != '') {
        \Log::error($e->getMessage() . ' ' . 'at line number' . ' ' . $e->getline() . ' ' . 'in file name' . ' ' . $e->getFile());
    }
    $validationMessage = [];
    $errorMessage = [];
    $success = true;
    if (array_key_exists('validationMessage', $params) && !empty($params['validationMessage'])) {
        $validationMessage = $params['validationMessage'];
        $success = false;
    }

    if (array_key_exists('errorMessage', $params) && !empty($params['errorMessage'])) {
        $errorMessage = $params['errorMessage'];
        $success = false;
    }

    switch ($params['type']) {
        case 'success':
            return response(['results' => $params['data'], 'errors' => ['validationMessage' => $validationMessage, 'errorMessage' => $errorMessage], 'status' => $success], 200);
            break;

        case 'error':
            $err = collect();
            if (isset($validationMessage) && is_object($validationMessage) && !empty($validationMessage->messages())) {
                foreach ($validationMessage->messages() as $key => $validationMsg) {
                    foreach ($validationMsg as $msg) {
                        $err->push([$key => $msg]);
                    }
                }
            }
            return response(['results' => $params['data'], 'errors' => ['validationMessage' => $err, 'errorMessage' => $errorMessage], 'status' => $success], 422);
            break;

        default:
            return "Please check given: {$params['type']} and {json_encode($params)}";
    }
}

/**
 * return the response as per the request behaviour
 * @param string $dateTime
 * @return string
 */

function formatAttendanceDateTime($dateTime)
{
    $dateTime = str_replace("T", " ", $dateTime);
    $date = date_create($dateTime);
    return date_format($date, "d-M-Y h:i a");
}

function attendanceYear()
{
    return ['2025', '2026'];
}

/**
 * This function will convert the excel data
 * into 1900 system correct format
 *
 * @param string $excelDate
 * @return string
 */
function excelDateToDate($excelDate, $excelExport = '')
{
    if (!is_numeric($excelDate)) {
        $date = DateTime::createFromFormat('m/d/Y', $excelDate);
        if ($date) {
            return $date->format('d-F-Y');
        }
    }

    if ($excelDate >= 60) {
        $excelDate--;
    }

    $baseDate = new DateTime('1900-01-01');
    $baseDate->modify('+' . ($excelDate - 1) . ' days');

    if ($excelExport != '') {
        return $baseDate->format('m/d/Y');
    }
    return $baseDate->format('d-F-Y');
}

/**
 *
 * generate parameter for excel upload
 *
 * @param object $request
 * @param strin $excelName
 * @return array
 */
function processExcelParamter($request, $excelName)
{
    $filePath = $request->file('excel_sheet')->storeAs('uploads_certificate_excel', $excelName . time() . '.' . $request->file('excel_sheet')->getClientOriginalExtension(), 'public');
    $email = Auth::user()->email;
    return [
        'email' => $email,
        'file_path' => $filePath
    ];
}

function calculateProgressPercentage()
{
    $jobs = DB::table('jobs')->get();
    foreach ($jobs as $job) {
        $command = json_decode($job->payload)->data->command;
        $decodedObject = unserialize($command);
        $reflectionClass = new ReflectionClass($decodedObject);
        $prop = $reflectionClass->getProperty('userEmail');
        $prop->setAccessible(true);
        $prop->getValue($decodedObject);
        if (Auth::user()->email == $prop->getValue($decodedObject)) {
            $createdAt = Carbon::createFromFormat('Y-m-d H:i:s', date('Y-m-d H:i:s', $job->created_at), 'Asia/Kolkata');;
            $currentTime = Carbon::now();
            $timeDifferenceInSeconds = $createdAt->diffInSeconds($currentTime);
            $percentCompleted = ($timeDifferenceInSeconds / 10);
            $percentCompleted = min(max($percentCompleted, 0), 100);
            return round($percentCompleted, 2);
        }
    }
    return false;
}


if (!function_exists('seo')) {
    function seo()
    {
        return app('seo');
    }
}


/**
 * Uploads an image to the specified directory.
 *
 * @param \Illuminate\Http\UploadedFile $file The uploaded image file.
 * @param string $directory The target directory within the 'storage' folder.
 * @param string $imageExitsPath The path to an existing image to be deleted before uploading.
 *
 * @return string The path to the uploaded image within the 'storage' folder.
 */
function uploadImage($file, $directory, $imageExitsPath = false)
{
    if ($imageExitsPath && file_exists(public_path('storage/' . $imageExitsPath))) {
        unlink(public_path('storage/' . $imageExitsPath));
    }

    $extension = $file->getClientOriginalExtension();
    $imageName = time() . '-' . bin2hex(random_bytes(5)) . '.' . $extension;
    $filePath = $directory . '/' . $imageName;
    $file->move(public_path('storage/'.$directory), $imageName);
    // $fullPath = public_path('storage/' . $filePath);

    if (!file_exists(public_path('storage/' . $directory))) {
        mkdir(public_path('storage/' . $directory), 0755, true);
    }

    // switch (strtolower($extension)) {
    //     case 'jpeg':
    //     case 'jpg':
    //         $srcImage = imagecreatefromjpeg($file->getPathname());
    //         break;
    //     case 'png':
    //         $srcImage = imagecreatefrompng($file->getPathname());
    //         break;
    //     case 'gif':
    //         $srcImage = imagecreatefromgif($file->getPathname());
    //         break;
    //     default:
    //         throw new Exception('Unsupported image type');
    // }

    // $width = imagesx($srcImage);
    // $height = imagesy($srcImage);

    // $newWidth = 800;
    // $newHeight = ($height / $width) * $newWidth;

    // if ($width <= $newWidth) {
    //     $newWidth = $width;
    //     $newHeight = $height;
    // }

    // $dstImage = imagecreatetruecolor($newWidth, $newHeight);

    // if ($extension === 'png' || $extension === 'gif') {
    //     imagealphablending($dstImage, false);
    //     imagesavealpha($dstImage, true);
    // }

    // imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    // switch (strtolower($extension)) {
    //     case 'jpeg':
    //     case 'jpg':
    //         imagejpeg($dstImage, $fullPath, 80);
    //         break;
    //     case 'png':
    //         imagepng($dstImage, $fullPath, 8);
    //         break;
    //     case 'gif':
    //         imagegif($dstImage, $fullPath);
    //         break;
    // }

    // imagedestroy($srcImage);
    // imagedestroy($dstImage);

    return $filePath;
}


/**
 * Uploads and removes an image from storage.
 *
 * This function checks if an image exists at the given path and, if so,
 * removes it from the storage directory.
 *
 * @param string|null $imageExitsPath The path to the image relative to the storage directory.
 *                                  This can be null if no existing image path is provided.
 *
 * @return void
 */
function uploadImageRemove($imageExitsPath)
{
    if ($imageExitsPath && file_exists(public_path('storage/' . $imageExitsPath))) {
        unlink(public_path('storage/' . $imageExitsPath));
    }
}


// multi language
if (!function_exists('getTranslated')) {
    function getTranslated($model, $field)
    {
        $locale = app()->getLocale();
        $translatedField = $locale == 'en' ? "en_$field" : $field;
        return $model->$translatedField ?? $model->$field;
    }
}

if (!function_exists('getTranslatedConfig')) {
    function getTranslatedConfig($noraml, $en)
    {
        $locale = app()->getLocale();
        $translatedField = $locale == 'en' ? getConfig($en) : getConfig($noraml);

        if ($translatedField == "" || empty($translatedField)) {
            return getConfig($noraml);
        }
        return $translatedField;
    }
}

function saveImageLive($image, $path, $imageExitsPath = null)
{
    if ($imageExitsPath) {
        $imagePath = parse_url($imageExitsPath, PHP_URL_PATH);
        $absolutePath = public_path(ltrim($imagePath, '/'));
        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        }
    }

    $imageName = time() . bin2hex(random_bytes(5)) . '.' . $image->extension();
    $image->move(public_path($path), $imageName);
    return url($path . '/' . $imageName);
}


function removeImageLive($imageExitsPath)
{
    $imagePath = parse_url($imageExitsPath, PHP_URL_PATH);
    $absolutePath = public_path(ltrim($imagePath, '/'));
    if (file_exists($absolutePath)) {
        unlink($absolutePath);
    }
}
