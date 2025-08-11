<?php
namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobQuestion;
use App\Models\JobSkill;
use App\Models\ApplyService;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'category' => 'required|string',
            'job_type' => 'required|in:Full Time,Part Time,Freelance',
            'work_place' => 'required|in:On Site,Remote,Hybrid',
            'country' => 'required|string',
            'city' => 'required|string',
            'experience_from' => 'required|integer|min:0',
            'experience_to' => 'required|integer|min:0|gte:experience_from',
            'salary_range' => 'required|string',
            'deadline' => 'required|date',
            'skills' => 'nullable|array',
            'skills.*' => 'string',
            'questions' => 'nullable|array',
            'questions.*' => 'string'
        ]);

        $job = Job::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'category' => $request->category,
            'job_type' => $request->job_type,
            'work_place' => $request->work_place,
            'country' => $request->country,
            'city' => $request->city,
            'experience_from' => $request->experience_from,
            'experience_to' => $request->experience_to,
            'salary_range' => $request->salary_range,
            'deadline' => $request->deadline
        ]);

        foreach ($request->questions ?? [] as $q) {
            JobQuestion::create(['job_id' => $job->id, 'question_text' => $q]);
        }

        foreach ($request->skills ?? [] as $skill) {
            JobSkill::create(['job_id' => $job->id, 'skill' => $skill]);
        }

        return response()->json([
    'message' => 'Job posted successfully','job_id' => $job->id], 201);
    }

    public function index(Request $request)
{
    $perPage = min(max((int) $request->input('per_page', 10), 1), 20);

    $jobs = Job::with([
            'user:id,account_type',
            'user.solo:user_id,full_name,city',
            'user.company:user_id,company_name,city',
            'skills:id,job_id,skill'
        ])
        ->latest()
        ->paginate($perPage);

    return response()->json([
        'status'  => true,
        'message' => 'Jobs retrieved successfully',
        'data'    => $jobs->map(function ($job) {
            return [
                'id'              => $job->id,
                'title'           => $job->title,
                'category'        => $job->category,
                'job_type'        => $job->job_type,
                'work_place'      => $job->work_place,
                'country'         => $job->country,
                'city'            => $job->city,
                'experience_from' => $job->experience_from,
                'experience_to'   => $job->experience_to,
                'salary_range'    => $job->salary_range,
                'deadline'        => $job->deadline,
                'skills'          => $job->skills->pluck('skill'),
                'posted_by'       => $job->user->account_type === 'solo'
                                        ? $job->user->solo?->full_name
                                        : $job->user->company?->company_name,
                'created_at'      => $job->created_at
            ];
        }),
        'pagination' => [
            'total'        => $jobs->total(),
            'per_page'     => $jobs->perPage(),
            'current_page' => $jobs->currentPage(),
            'last_page'    => $jobs->lastPage(),
        ]
    ]);
}

public function show(Job $job)
{
    $job->load([
        'user:id,account_type',
        'user.solo:user_id,full_name,city',
        'user.company:user_id,company_name,city',
        'skills:id,job_id,skill',
        'questions:id,job_id,question_text',
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Job details retrieved successfully',
        'data'    => [
            'id'              => $job->id,
            'title'           => $job->title,
            'category'        => $job->category,
            'job_type'        => $job->job_type,
            'work_place'      => $job->work_place,
            'country'         => $job->country,
            'city'            => $job->city,
            'experience_from' => $job->experience_from,
            'experience_to'   => $job->experience_to,
            'salary_range'    => $job->salary_range,
            'deadline'        => $job->deadline,
            'skills'          => $job->skills->pluck('skill'),
            'questions'       => $job->questions->pluck('question_text'),
            'posted_by'       => $job->user->account_type === 'solo'
                                    ? $job->user->solo?->full_name
                                    : $job->user->company?->company_name,
            'created_at'      => $job->created_at
        ]
    ]);
}



    public function searchMyJobs(Request $request)
    {
        $request->validate([
            'q'           => 'nullable|string|max:100',
            'category'        => 'nullable|string|max:100',
            'job_type'        => 'nullable|in:Full Time,Part Time,Freelance',
            'work_place'      => 'nullable|in:On Site,Remote,Hybrid',
            'country'         => 'nullable|string|max:100',
            'city'            => 'nullable|string|max:100',
            'experience_min'  => 'nullable|integer|min:0',
            'experience_max'  => 'nullable|integer|min:0',
            'skills'          => 'nullable|array',
            'skills.*'        => 'string|max:50',
            'sort'            => 'nullable|in:latest,deadline,title',
            'per_page'        => 'nullable|integer|min:1|max:100',
        ]);

        $userId  = $request->user()->id;
        $perPage = $request->integer('per_page', 10);

        $query = Job::query()
            ->with(['skills'])
            ->where('user_id', $userId);

        $query->when($request->filled('category'),  fn($q) => $q->where('category',  $request->category))
              ->when($request->filled('job_type'),  fn($q) => $q->where('job_type',  $request->job_type))
              ->when($request->filled('work_place'),fn($q) => $q->where('work_place',$request->work_place))
              ->when($request->filled('country'),   fn($q) => $q->where('country',   $request->country))
              ->when($request->filled('city'),      fn($q) => $q->where('city',      $request->city))
              ->when($request->filled('experience_min'), fn($q) =>
                    $q->where('experience_from','>=',$request->experience_min))
              ->when($request->filled('experience_max'), fn($q) =>
                    $q->where('experience_to','<=',$request->experience_max))
              ->when($request->filled('skills'), function ($q) use ($request) {
                    $skills = (array) $request->skills;
                    $q->whereHas('skills', fn($sq) => $sq->whereIn('skill', $skills));
              });

        if ($request->filled('q')) {
            $kw = trim($request->q);
            $query->where(function ($qq) use ($kw) {
                $qq->where('title','like',"%{$kw}%")
                   ->orWhere('category','like',"%{$kw}%")
                   ->orWhere('city','like',"%{$kw}%");
            });
        }

        match ($request->input('sort')) {
            'deadline' => $query->orderBy('deadline', 'asc'),
            'title'    => $query->orderBy('title', 'asc'),
            default    => $query->latest(),
        };

        $jobs = $query->paginate($perPage);

        return response()->json($jobs);
    }

public function candidates(Request $request, Job $job)
{

    if ($job->user_id !== $request->user()->id) {
        return response()->json(['error' => 'Not authorized'], 403);
    }


    $request->validate([
        'q'          => 'nullable|string|max:100',
        'account'    => 'nullable|in:solo,company',
        'city'       => 'nullable|string|max:100',
        'skills'     => 'nullable|array',
        'skills.*'   => 'string|max:50',
        'sort'       => 'nullable|in:latest,name',
        'per_page'   => 'nullable|integer|min:1|max:100',
    ]);

    $perPage = $request->integer('per_page', 10);


    $apps = ApplyService::query()
        ->with([
            'user:id,email,account_type,user_role',
            'user.solo:id,user_id,full_name,city,years_experience,education_level,skills',
            'user.company:id,user_id,company_name,city,industry'
        ])
        ->where('job_id', $job->id);


    if ($request->filled('account')) {
        $apps->whereHas('user', fn($q) => $q->where('account_type', $request->account));
    }

    if ($request->filled('city')) {
        $city = $request->city;
        $apps->where(function ($q) use ($city) {
            $q->whereHas('user.solo', fn($sq) => $sq->where('city', $city))
              ->orWhereHas('user.company', fn($cq) => $cq->where('city', $city));
        });
    }


    if ($request->filled('q')) {
        $kw = '%' . trim($request->q) . '%';
        $apps->where(function ($q) use ($kw) {
            $q->whereHas('user.solo', fn($sq) => $sq->where('full_name', 'like', $kw))
              ->orWhereHas('user.company', fn($cq) => $cq->where('company_name', 'like', $kw));
        });
    }


    if ($request->filled('skills')) {
        $skills = (array) $request->skills;
        $apps->where(function ($q) use ($skills) {

            $q->whereHas('user.solo', function ($sq) use ($skills) {
                $sq->where(function ($ssq) use ($skills) {
                    foreach ($skills as $s) {
                        $ssq->orWhereJsonContains('skills', $s);
                    }
                });
            });
        });
    }


    if ($request->input('sort') === 'name') {

        $apps->orderByRaw("
            COALESCE(
                (SELECT full_name FROM solos WHERE solos.user_id = apply_services.user_id),
                (SELECT company_name FROM companies WHERE companies.user_id = apply_services.user_id),
                ''
            ) asc
        ")->latest('apply_services.created_at');
    } else {

        $apps->latest();
    }

    $result = $apps->paginate($perPage);

    return response()->json($result);
}
}
