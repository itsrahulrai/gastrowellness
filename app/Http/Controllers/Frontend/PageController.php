<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function about()    { return view('frontend.pages.about'); }
    public function profile()    { return view('frontend.pages.profile'); }
    public function faq()      { return view('frontend.pages.faq'); }
    // public function privacy()  { return view('frontend.pages.privacy'); }
    // public function terms()    { return view('frontend.pages.terms'); }
    // public function refund()   { return view('frontend.pages.refund'); }

    public function contact()  { return view('frontend.pages.contact'); }

  public function submitContact(Request $request)
  {
    $data = $request->validate([
        'name'    => 'required|string|max:100',
        'email'   => 'required|email',
        'phone'   => 'nullable|string|max:20',
        'subject' => 'nullable|string|max:200',
        'message' => 'required|string|max:2000',
    ]);

    $adminEmail = config('mail.admin_address') ?: (function_exists('setting') ? setting('site_email') : null) ?: 'gastrowellness1234@gmail.com';

    try {
        Mail::send([], [], function ($message) use ($data, $adminEmail) {
            $message->to($adminEmail)
                    ->replyTo($data['email'], $data['name'])
                    ->subject('🔔 New Contact Inquiry: ' . ($data['subject'] ?? 'General Consultation'))
                    ->html("
                    <!DOCTYPE html>
                    <html>
                    <head>
                    <meta charset='UTF-8'>
                    </head>
                    <body style='margin:0;padding:0;background:#f4f6f9;font-family:Arial,sans-serif;'>

                    <div style='max-width:650px;margin:30px auto;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;'>

                        <div style='background:#087A45;padding:25px;text-align:center;'>
                            <h1 style='margin:0;color:#fff;font-size:22px;'>
                                🌿 New Contact / Consultation Inquiry
                            </h1>
                            <p style='margin:6px 0 0;color:#CFFFDC;font-size:14px;'>Gastro Wellness E-Commerce & Clinic Portal</p>
                        </div>

                        <div style='padding:30px;'>

                            <p style='margin-top:0;color:#6b7280;font-size:14px;'>
                                A customer has submitted an inquiry through the Gastro Wellness website.
                            </p>

                            <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse;'>

                                <tr>
                                    <td style='padding:12px 0;border-bottom:1px solid #eee;width:140px;color:#64748b;'>
                                        <strong>Full Name</strong>
                                    </td>
                                    <td style='padding:12px 0;border-bottom:1px solid #eee;color:#0f172a;font-weight:600;'>
                                        {$data['name']}
                                    </td>
                                </tr>

                                <tr>
                                    <td style='padding:12px 0;border-bottom:1px solid #eee;color:#64748b;'>
                                        <strong>Email Address</strong>
                                    </td>
                                    <td style='padding:12px 0;border-bottom:1px solid #eee;'>
                                        <a href='mailto:{$data['email']}' style='color:#087A45;text-decoration:none;font-weight:600;'>
                                            {$data['email']}
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td style='padding:12px 0;border-bottom:1px solid #eee;color:#64748b;'>
                                        <strong>Phone Number</strong>
                                    </td>
                                    <td style='padding:12px 0;border-bottom:1px solid #eee;color:#0f172a;'>
                                        <a href='tel:".($data['phone'] ?? '')."' style='color:#087A45;text-decoration:none;'>
                                            ".($data['phone'] ?? 'N/A')."
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td style='padding:12px 0;border-bottom:1px solid #eee;color:#64748b;'>
                                        <strong>Subject / Query</strong>
                                    </td>
                                    <td style='padding:12px 0;border-bottom:1px solid #eee;color:#0f172a;'>
                                        ".($data['subject'] ?? 'General Inquiry')."
                                    </td>
                                </tr>

                            </table>

                            <div style='margin-top:25px;'>
                                <h3 style='margin-bottom:10px;color:#064E3B;font-size:15px;'>
                                    Message Details
                                </h3>

                                <div style='background:#EFF8F1;border-left:4px solid #087A45;padding:16px;border-radius:6px;color:#1e293b;line-height:1.7;'>
                                    ".nl2br(e($data['message']))."
                                </div>
                            </div>

                        </div>

                        <div style='background:#f8fafc;padding:15px;text-align:center;font-size:12px;color:#94a3b8;border-top:1px solid #e2e8f0;'>
                            This message was sent from the Gastro Wellness Contact Form to {$adminEmail}.
                        </div>

                    </div>

                    </body>
                    </html>
                    ");
        });
    } catch (\Throwable $e) {
        \Log::error('Contact form email failed: ' . $e->getMessage());
    }

    return back()->with(
        'success',
        'Thank you! Your message has been sent successfully. Our clinical coordinator will reach back to you shortly.'
    );
  }
    public function newsletter(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        \App\Models\NewsletterSubscriber::firstOrCreate(['email' => $request->email]);
        return back()->with('success', 'Subscribed successfully!');
    }

    public function sitemap()
    {
        $products      = \App\Models\Product::active()->get(['slug', 'updated_at']);
        $categories    = \App\Models\Category::active()->get(['slug', 'updated_at']);
        $subcategories = \App\Models\Subcategory::with('category:id,slug')->where('is_active', true)->get(['id', 'category_id', 'slug', 'updated_at']);
        $blogs         = \App\Models\Blog::published()->get(['slug', 'updated_at']);
        $pages         = \App\Models\Page::where('status', 'published')->get(['slug', 'updated_at']);

        return response()->view('frontend.pages.sitemap', compact('products', 'categories', 'subcategories', 'blogs', 'pages'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin/',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /account',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /wishlist',
            'Sitemap: ' . url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines))->header('Content-Type', 'text/plain');
    }

    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('frontend.page', compact('page'));
    }
}
