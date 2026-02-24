<?php

namespace Modules\MyTeams\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Team\Models\Team;

class MyTeamsList extends Component
{
    #[Layout('layouts.panel.master')]
    public function render()
    {
        $teams = Team::where('company_id', auth()->user()->company->id)
            ->orderBy('created_at', 'DESC')
            ->paginate(20);

        $teams->getCollection()->transform(function ($team) {
            return [
                'id' => $team->id,
                'title' => $team->title,
                'slug' => $team->slug,
                'image' => $team->image,
            ];
        });

        return view('myteams::my-teams-list', [
            'teams' => $teams
        ]);
    }

    // متد حذف همکاران
    public function deleteTeam($id)
    {
        $team = Team::find($id);

        if (!$team) {
            session()->flash('error', 'همکار مورد نظر پیدا نشد.');
            return;
        }

        $team->delete();

        session()->flash('message', 'همکار با موفقیت حذف شد.');

        // بروزرسانی جدول
      //  $this->emit('teamDeleted');
    }
}
