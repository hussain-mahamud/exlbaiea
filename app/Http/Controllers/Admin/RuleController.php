<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RuleController extends Controller
{
    public function index()
    {
        $rules = Rule::orderBy('sort_order')->orderBy('id')->paginate(15);

        return view('admin.rules.index', compact('rules'));
    }

    public function create()
    {
        return view('admin.rules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'content'    => ['required', 'string'],
            'section'    => ['nullable', 'string', 'max:100'],
            'is_active'  => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('rules/attachments', 'public');
        }

        $validated['is_active']  = $request->boolean('is_active');
        $validated['created_by'] = auth()->id();

        Rule::create($validated);

        return redirect()->route('admin.rules.index')
            ->with('success', 'Rule created successfully.');
    }

    public function show(Rule $rule)
    {
        return view('admin.rules.show', compact('rule'));
    }

    public function edit(Rule $rule)
    {
        return view('admin.rules.edit', compact('rule'));
    }

    public function update(Request $request, Rule $rule)
    {
        $validated = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'content'    => ['required', 'string'],
            'section'    => ['nullable', 'string', 'max:100'],
            'is_active'  => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        if ($request->hasFile('attachment')) {
            if ($rule->attachment) {
                Storage::disk('public')->delete($rule->attachment);
            }
            $validated['attachment'] = $request->file('attachment')->store('rules/attachments', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $rule->update($validated);

        return redirect()->route('admin.rules.index')
            ->with('success', 'Rule updated successfully.');
    }

    public function destroy(Rule $rule)
    {
        if ($rule->attachment) {
            Storage::disk('public')->delete($rule->attachment);
        }

        $rule->delete();

        return redirect()->route('admin.rules.index')
            ->with('success', 'Rule deleted successfully.');
    }
}
