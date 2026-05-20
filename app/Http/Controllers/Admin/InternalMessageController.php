<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\InternalMessage;
use App\Models\User;
use Illuminate\Http\Request;

class InternalMessageController extends Controller
{
    public function index()
    {
        $messages = InternalMessage::with(['sender', 'receiver'])
            ->where('receiver_id', auth()->id())
            ->orWhere('sender_id', auth()->id())
            ->latest()
            ->get();
        return view('admin.internal-messages.index', compact('messages'));
    }

    public function create()
    {
        $users = User::where('id', '!=', auth()->id())->orderBy('name')->get();
        return view('admin.internal-messages.form', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $validated['sender_id'] = auth()->id();
        InternalMessage::create($validated);

        return redirect()->route('admin.internal-messages.index')
            ->with('success', 'Mensaje enviado correctamente.');
    }

    public function show(InternalMessage $internalMessage)
    {
        if ($internalMessage->receiver_id === auth()->id() && !$internalMessage->is_read) {
            $internalMessage->update(['is_read' => true, 'read_at' => now()]);
        }

        $internalMessage->load(['sender', 'receiver']);
        return view('admin.internal-messages.show', compact('internalMessage'));
    }

    public function destroy(InternalMessage $internalMessage)
    {
        $internalMessage->delete();
        return redirect()->route('admin.internal-messages.index')
            ->with('success', 'Mensaje eliminado correctamente.');
    }
}
