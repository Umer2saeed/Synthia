<?php
//
//namespace App\Http\Controllers\Admin;
//
//use App\Http\Controllers\Controller;
//use App\Models\Comment;
//use App\Models\Post;
//use App\Models\User;
//use App\Services\CacheService;
//
//class DashboardController extends Controller
//{
//    public function __construct(
//        private CacheService $cache
//    )
//    {
//    }
//
//    public function index()
//    {
//        /*
//        |----------------------------------------------------------------------
//        | CACHED — shared stats (same for all admins, refreshes every 5 min)
//        |----------------------------------------------------------------------
//        | getDashboardStats() returns an array like:
//        |   ['totalPosts' => 42, 'pendingComments' => 3, ...]
//        |
//        | extract() converts that array into local variables:
//        |   $totalPosts = 42
//        |   $pendingComments = 3
//        |   ...
//        |
//        | This means the dashboard.blade.php view uses the same variable
//        | names it already has — zero changes needed in the view.
//        */
//        $stats = $this->cache->getDashboardStats();
//        extract($stats);
//
//        /*
//        |----------------------------------------------------------------------
//        | NOT CACHED — recent activity (must always be fresh for admins)
//        |----------------------------------------------------------------------
//        | Admins need to see the very latest posts and comments immediately.
//        | If we cached these, an admin who just published a post would not
//        | see it in the recent list for up to 5 minutes — very confusing.
//        */
//        $recentPosts = Post::with(['category'])
//            ->latest()
//            ->limit(6)
//            ->get();
//
//        $recentComments = Comment::with(['user', 'post'])
//            ->whereHas('post')
//            ->latest()
//            ->limit(5)
//            ->get();
//
//        $recentUsers = User::with(['roles'])
//            ->latest()
//            ->limit(5)
//            ->get();
//
//        /*
//        |----------------------------------------------------------------------
//        | NOT CACHED — personalized per logged-in admin
//        |----------------------------------------------------------------------
//        | These numbers are different for every user.
//        | Caching them would cause Admin A to see Admin B's personal stats.
//        */
//        $myPostsCount = Post::where('user_id', auth()->id())->count();
//        $myDraftsCount = Post::where('user_id', auth()->id())
//            ->where('status', 'draft')
//            ->count();
//        $myCommentsCount = Comment::where('user_id', auth()->id())->count();
//
//        /*
//        | compact() picks up ALL local variables including those created
//        | by extract($stats) above.
//        | The view receives the exact same variable names as before.
//        | Your dashboard.blade.php requires absolutely zero changes.
//        */
//        return view('admin.dashboard', compact(
//            'totalPosts', 'postsThisMonth', 'totalComments',
//            'commentsThisWeek', 'totalUsers', 'usersThisMonth',
//            'totalCategories', 'totalTags', 'pendingComments',
//            'draftPosts', 'scheduledPosts', 'publishedPosts',
//            'postsByStatus', 'topCategories', 'topTags',
//            'recentPosts', 'recentComments', 'recentUsers',
//            'myPostsCount', 'myDraftsCount', 'myCommentsCount',
//        ));
//    }
//}


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Services\CacheService;

class DashboardController extends Controller
{
    public function __construct(private CacheService $cache)
    {
    }

    public function index()
    {
        // Shared stats, identical for every admin, cached for 5 minutes by CacheService.
        $stats = $this->cache->getDashboardStats();

        // Recent activity: never cached, admins must see their newest content at once.
        $recentPosts = Post::with(['category'])
            ->latest()
            ->limit(6)
            ->get();

        $recentComments = Comment::with(['user', 'post'])
            ->whereHas('post')
            ->latest()
            ->limit(5)
            ->get();

        $recentUsers = User::with(['roles'])
            ->latest()
            ->limit(5)
            ->get();

        // Personal numbers: different for every admin, so never cached.
        $myPostsCount = Post::where('user_id', auth()->id())->count();
        $myDraftsCount = Post::where('user_id', auth()->id())->where('status', 'draft')->count();
        $myCommentsCount = Comment::where('user_id', auth()->id())->count();

        $totalViews = Post::sum('views');

        return view('admin.dashboard', array_merge($stats, compact(
            'recentPosts', 'recentComments', 'recentUsers',
            'myPostsCount', 'myDraftsCount', 'myCommentsCount',
            'totalViews'
        )));
    }
}
