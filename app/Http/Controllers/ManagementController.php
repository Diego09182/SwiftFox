<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Club;
use App\Models\File;
use App\Models\Opinion;
use App\Models\Post;
use App\Models\Prize;
use App\Models\PrizeRedemption;
use App\Models\Report;
use App\Models\User;
use App\Models\Video;
use App\Models\Work;
use Illuminate\Http\Request;

class ManagementController extends Controller
{
    public function index()
    {
        return view('swiftfox.management.index');
    }

    public function users()
    {
        $users = User::paginate(8);

        return view('swiftfox.management.users', compact('users'));
    }

    public function reports()
    {
        $reports = Report::orderBy('id', 'desc')->paginate(8);

        return view('swiftfox.management.reports', compact('reports'));
    }

    public function posts()
    {
        $posts = Post::orderBy('id', 'desc')->paginate(8);

        return view('swiftfox.management.posts', compact('posts'));
    }

    public function articles()
    {
        $articles = Article::orderBy('id', 'desc')->paginate(8);

        return view('swiftfox.management.articles', compact('articles'));
    }

    public function opinions()
    {
        $opinions = Opinion::orderBy('id', 'desc')->paginate(8);

        return view('swiftfox.management.opinions', compact('opinions'));
    }

    public function works()
    {
        $works = Work::orderBy('id', 'desc')->paginate(8);

        return view('swiftfox.management.works', compact('works'));
    }

    public function clubs()
    {
        $clubs = Club::orderBy('id', 'desc')->paginate(8);

        return view('swiftfox.management.clubs', compact('clubs'));
    }

    public function videos()
    {
        $videos = Video::orderBy('id', 'desc')->paginate(8);

        return view('swiftfox.management.videos', compact('videos'));
    }

    public function files()
    {
        $files = File::orderBy('id', 'desc')->paginate(8);

        return view('swiftfox.management.files', compact('files'));
    }

    public function prizeRedemptions()
    {
        $redemptions = PrizeRedemption::orderBy('id', 'desc')->paginate(8);

        return view('swiftfox.management.prizeRedemptions', compact('redemptions'));
    }

    public function prizes()
    {
        $prizes = Prize::orderBy('id', 'desc')->paginate(8);

        return view('swiftfox.management.prizes', compact('prizes'));
    }

    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'administration' => 'required|integer|min:1|max:5',
            'status' => 'required|integer|in:0,1',
        ]);

        $user->update($validatedData);

        return redirect()->route('management.index')->with('success', '使用者權限和停用狀態已成功更新');
    }
}
