<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class InvitationController extends Controller
{

    public function store(Request $request)
    {

        $request->validate([
            'job_id'      => 'required|exists:jobs,id',
            'provider_id' => 'required|exists:users,id',
        ]);

        $job = Job::findOrFail($request->job_id);


        if ($job->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Not authorized'], 403);
        }

        $invitation = Invitation::create([
            'job_id'       => $job->id,
            'requester_id' => $request->user()->id,
            'provider_id'  => $request->provider_id,
        ]);

        return response()->json(['message' => 'Invitation sent', 'invitation' => $invitation], 201);
    }

    public function index(Request $request)
    {
        $invitations = Invitation::with('job')
            ->where('provider_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate(10);

        return response()->json($invitations);
    }


    public function accept(Invitation $invitation)
    {
        if ($invitation->provider_id !== Auth::id()) {
            return response()->json(['error' => 'Not authorized'], 403);
        }

        $invitation->update(['status' => 'accepted']);

        return response()->json(['message' => 'Invitation accepted']);
    }

    public function reject(Invitation $invitation)
    {
        if ($invitation->provider_id !== Auth::id()) {
            return response()->json(['error' => 'Not authorized'], 403);
        }

        $invitation->update(['status' => 'rejected']);

        return response()->json(['message' => 'Invitation rejected']);
    }
}
