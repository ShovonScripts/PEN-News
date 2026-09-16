<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>সাপ্তাহিক নিউজলেটার ডাইজেস্ট</title>
</head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:'Segoe UI',Tahoma,Arial,sans-serif;color:#1a1a1a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-top:4px solid #E02020;">
                    {{-- Header --}}
                    <tr>
                        <td style="padding:20px 24px;border-bottom:1px solid #e0e0e0;">
                            <a href="{{ url('/') }}" style="font-size:24px;font-weight:bold;color:#E02020;text-decoration:none;">পেন নিউজ</a>
                            <p style="margin:6px 0 0;font-size:12px;color:#999;">সাপ্তাহিক ডাইজেস্ট — {{ bn_date($weekStart) }} থেকে {{ bn_date(now()) }}</p>
                        </td>
                    </tr>

                    {{-- Stories --}}
                    @foreach($articles as $article)
                        <tr>
                            <td style="padding:16px 24px;border-bottom:1px solid #eee;">
                                @if($article->featured_image_url)
                                    <img src="{{ $article->featured_image_url }}" alt="{{ $article->title_bn }}" style="width:100%;max-height:240px;object-fit:cover;margin-bottom:10px;">
                                @endif
                                @if($article->category)
                                    <span style="font-size:10px;font-weight:bold;text-transform:uppercase;letter-spacing:1px;color:#E02020;">{{ $article->category->name_bn }}</span>
                                @endif
                                <h2 style="margin:4px 0 8px;font-size:17px;line-height:1.4;">
                                    <a href="{{ route('article.show', $article->slug) }}" style="color:#0d0d0d;text-decoration:none;">{{ $article->title_bn }}</a>
                                </h2>
                                @if($article->excerpt_bn)
                                    <p style="margin:0;font-size:13px;line-height:1.6;color:#666;">{{ Str::limit($article->excerpt_bn, 180) }}</p>
                                @endif
                                <p style="margin:8px 0 0;font-size:12px;color:#999;">{{ bn_age($article->published_at) }}</p>
                            </td>
                        </tr>
                    @endforeach

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:18px 24px;background:#0d0d0d;">
                            <p style="margin:0 0 6px;font-size:12px;color:#bbb;">
                                আপনি {{ config('app.name') }}-এর নিউজলেটারে সাবস্ক্রাইব করেছেন।
                            </p>
                            <p style="margin:0;font-size:12px;">
                                <a href="{{ $unsubscribeUrl }}" style="color:#ff6b6b;">আনসাবস্ক্রাইব করুন</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
