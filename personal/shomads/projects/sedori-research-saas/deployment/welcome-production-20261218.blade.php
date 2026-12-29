@php
    $isMember = auth()->check();
    $hasPaidAccess = $isMember && app(\App\Support\SubscriptionAccess::class)->hasPaidAccess(auth()->id());
    $checkoutRoute = config('services.billing.provider', 'stripe') === 'paypal'
        ? route('billing.paypal.checkout')
        : route('billing.checkout');
@endphp
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SEDORI ONEは、リサーチ、利益計算、在庫、出品、売上、分析を一つの商品記録でつなぎ、せどりの時間と利益を見直すサービスです。">
    <title>年間364時間を節約して、月30万円以上の利益アップへ｜SEDORI ONE</title>
    <style>
        :root{--blue:#1746b5;--blue-dark:#0b2b72;--ink:#11131a;--muted:#667080;--line:#d9dfeb;--pale:#f4f7fc;--navy:#090d18;--accent:#e5532e;--yellow:#ffe36e;--white:#fff}
        *{box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{margin:0;background:var(--white);color:var(--ink);font-family:"Noto Sans JP",Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;font-size:18px;line-height:1.9;letter-spacing:.02em}
        img,video{display:block;max-width:100%;height:auto}
        a{color:inherit;text-decoration:none}
        .top-links{position:relative;z-index:20;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;clear:both;width:100%;max-width:1160px;margin:0 auto;padding:18px 20px;color:var(--ink);background:#fff7bf;border-bottom:2px solid #e4cf45;font-size:15px;line-height:1.45;font-weight:900}
        .top-links a{display:flex;align-items:center;justify-content:center;min-height:56px;padding:9px 12px;border:2px solid #c9a900;border-radius:10px;background:#fff;color:var(--ink);text-align:center;text-decoration:none;box-shadow:0 2px 0 rgba(124,96,0,.18);transition:transform .15s,background .15s,box-shadow .15s}
        .top-links a:hover,.top-links a:focus-visible{background:#fffbe5;box-shadow:0 4px 0 rgba(124,96,0,.2);transform:translateY(-1px);outline:none}
        @media (max-width:760px){.top-links{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;padding:14px 12px;font-size:14px}.top-links a{min-height:52px;padding:8px 7px}}
        .signal-page{overflow:hidden;background:var(--white)}
        .signal-header{border-bottom:1px solid var(--line);background:rgba(255,255,255,.97)}
        .signal-header-inner{max-width:960px;margin:0 auto;padding:18px 24px;text-align:center}
        .signal-brand{display:inline-block;font-size:16px;font-weight:900;letter-spacing:.16em}
        .signal-brand-mark{display:inline-block;width:10px;height:10px;margin-right:8px;background:var(--blue);vertical-align:1px}
        .signal-header-tag{margin:4px 0 0;color:var(--muted);font-size:12px}
        .signal-hero{padding:76px 20px 92px;text-align:center;background:linear-gradient(180deg,#fff 0%,#f6f8fd 100%)}
        .signal-hero-inner,.signal-section-inner{max-width:960px;margin:0 auto}
        .signal-kicker,.signal-eyebrow{margin:0 0 20px;color:var(--blue);font-size:13px;font-weight:900;letter-spacing:.18em;text-align:center}
        .signal-hero h1{max-width:900px;margin:0 auto;font-size:clamp(38px,6.3vw,78px);line-height:1.16;letter-spacing:-.07em;font-weight:900}
        .signal-hero h1 .hero-line{display:block}
        .signal-hero h1 .hero-number{color:var(--blue);font-size:1.13em}
        .signal-hero h1 .hero-profit{color:var(--accent);font-size:1.13em}
        .signal-lead{max-width:780px;margin:34px auto 0;font-size:21px;line-height:1.9;text-align:left}
        .signal-lead strong{color:var(--blue-dark)}
        .signal-hero-stats{max-width:780px;margin:38px auto 0;padding:24px 0;border-top:3px solid var(--blue);border-bottom:1px solid var(--line)}
        .signal-hero-stats p{margin:7px 0;font-size:22px;font-weight:800}
        .signal-hero-stats strong{color:var(--blue);font-size:1.35em}
        .signal-hero-visual{max-width:780px;margin:52px auto 0;border:1px solid #c4cede;background:#f8faff;padding:8px}
        .signal-hero-visual img{width:100%;aspect-ratio:3/2;object-fit:cover}
        .signal-hero-caption{max-width:780px;margin:14px auto 0;color:var(--muted);font-size:14px;text-align:left}
        .signal-actions{max-width:620px;margin:38px auto 0}
        .signal-button{display:block;width:100%;padding:18px 24px;background:var(--blue);color:#fff;font-weight:900;line-height:1.45;border:1px solid var(--blue);text-align:center;transition:transform .2s,background .2s}
        button.signal-button{font:inherit;cursor:pointer}
        .signal-button:hover{background:var(--blue-dark);transform:translateY(-2px)}
        .signal-button.alt{margin-top:12px;background:#fff;color:var(--blue)}
        .signal-section{padding:100px 20px}
        .signal-section.pale{background:var(--pale)}
        .signal-section.dark{background:var(--navy);color:#fff}
        .signal-section.blue{background:var(--blue);color:#fff}
        h2{margin:0;text-align:center;font-size:clamp(31px,5vw,58px);line-height:1.25;letter-spacing:-.06em;font-weight:900}
        h3{margin:0;font-size:clamp(24px,3.4vw,38px);line-height:1.4;letter-spacing:-.04em;font-weight:900}
        .signal-intro{max-width:780px;margin:28px auto 0;font-size:21px;line-height:1.9}
        .signal-section.dark .signal-eyebrow,.signal-section.blue .signal-eyebrow{color:#b9ccff}
        .signal-checklist{max-width:780px;margin:42px auto 0;padding:0;list-style:none;border-top:1px solid rgba(255,255,255,.24)}
        .signal-checklist li{position:relative;padding:22px 0 22px 42px;border-bottom:1px solid rgba(255,255,255,.24);font-size:20px;font-weight:800}
        .signal-checklist li::before{content:"✓";position:absolute;left:0;top:20px;width:26px;height:26px;border:2px solid var(--yellow);color:var(--yellow);font-size:18px;line-height:21px;text-align:center}
        .signal-pain-close{max-width:780px;margin:38px auto 0;padding:26px 0;border-top:3px solid var(--yellow);font-size:25px;font-weight:900;line-height:1.7}
        .signal-benefits{max-width:780px;margin:50px auto 0;border-top:1px solid var(--line)}
        .signal-benefit{padding:30px 0;border-bottom:1px solid var(--line)}
        .signal-benefit-number{display:block;margin-bottom:8px;color:var(--blue);font-size:14px;font-weight:900;letter-spacing:.16em}
        .signal-benefit h3{font-size:27px}
        .signal-benefit p{margin:12px 0 0}
        .signal-benefit-result{margin-top:16px!important;color:var(--blue-dark);font-weight:900}
        .signal-math{background:#edf3ff}
        .signal-math-intro{max-width:780px;margin:28px auto 0;text-align:center;font-size:21px}
        .signal-math-list{max-width:780px;margin:44px auto 0}
        .signal-math-card{margin-top:18px;padding:28px 26px;background:#fff;border-left:6px solid var(--blue);box-shadow:0 12px 30px rgba(16,42,100,.08)}
        .signal-math-card:first-child{margin-top:0}
        .signal-math-label{margin:0;color:var(--blue);font-size:14px;font-weight:900;letter-spacing:.12em}
        .signal-math-card h3{margin-top:4px;color:var(--ink);font-size:30px}
        .signal-math-card h3 strong{color:var(--accent);font-size:1.28em}
        .signal-math-card p{margin:10px 0 0}
        .signal-feature-heading{max-width:780px;margin:0 auto;text-align:center}
        .signal-feature-heading p{margin:26px 0 0}
        .signal-feature{max-width:780px;margin:0 auto;padding:78px 0 0;border-top:1px solid rgba(255,255,255,.2)}
        .signal-feature:first-of-type{margin-top:58px}
        .signal-feature-label{margin:0 0 12px;color:#b9ccff;font-size:13px;font-weight:900;letter-spacing:.16em;text-align:center}
        .signal-feature h3{text-align:center;font-size:clamp(27px,4.2vw,45px)}
        .signal-screen{margin:30px auto 0;border:1px solid #9eb2dc;background:#fff;padding:8px}
        .signal-screen img{width:100%;background:#fff}
        .signal-video-wrap{margin:30px auto 0;padding:10px;background:#05070b;border:1px solid #5e7cca}
        .signal-feature-video-label{margin:0 0 9px;color:#b9ccff;font-size:13px;font-weight:800;letter-spacing:.08em}
        .signal-video-wrap video{width:100%;background:#000}
        .signal-feature-text{margin:24px auto 0}
        .signal-feature-text p{margin:16px 0 0}
        .signal-use{padding:18px 20px;background:rgba(255,255,255,.1);border-left:4px solid var(--yellow)}
        .signal-feature-result{font-weight:900;color:var(--yellow)}
        .signal-shift-section{background:#f7f9fe}
        .signal-shift-copy{max-width:780px;margin:34px auto 0}
        .signal-shift-copy p{margin:22px 0 0}
        .signal-shift-contrast{margin:34px 0 0!important;padding:24px 26px;background:#fff;border-left:6px solid var(--blue);box-shadow:0 12px 30px rgba(16,42,100,.08);font-size:22px;font-weight:900;line-height:1.9}
        .signal-shift-question{margin:76px auto 0!important;padding-top:28px;border-top:3px solid var(--blue)}
        .signal-shift-metric{max-width:780px;margin:34px auto 0;padding:28px 24px;background:#fff;border:2px solid #cad6f2;text-align:center}
        .signal-shift-metric p{margin:0;font-size:22px;font-weight:800;line-height:1.9}
        .signal-shift-metric strong{display:inline-block;color:var(--accent);font-size:clamp(34px,6vw,64px);font-weight:900;line-height:1.25;letter-spacing:-.06em}
        .signal-shift-cost{margin-top:36px!important;text-align:center;font-weight:800}
        .signal-shift-cost strong{display:block;color:var(--accent);font-size:clamp(42px,8vw,82px);font-weight:900;line-height:1.2;letter-spacing:-.08em}
        .signal-shift-close{max-width:780px;margin:52px auto 0;padding-top:28px;border-top:1px solid var(--line);font-size:23px;font-weight:900;line-height:1.9}
        .signal-shift-final{max-width:780px;margin:58px auto 0!important;padding:30px 20px;background:var(--navy);color:#fff;text-align:center;font-size:clamp(30px,5.4vw,56px);font-weight:900;line-height:1.45;letter-spacing:-.06em}
        .signal-price-section{padding:100px 20px;background:#fff3e8}
        .signal-price{max-width:780px;margin:42px auto 0;padding:54px 30px;background:#fff;border:3px solid var(--accent);box-shadow:0 24px 70px rgba(152,55,25,.15);text-align:center}
        .signal-special{display:inline-block;margin:0;padding:10px 18px;background:var(--accent);color:#fff;font-size:clamp(24px,4vw,42px);font-weight:900;line-height:1.3;letter-spacing:-.04em}
        .signal-old{margin:28px 0 0;color:var(--muted);font-size:20px}
        .signal-current{margin:8px 0 0;color:var(--accent);font-size:clamp(68px,13vw,130px);font-weight:900;letter-spacing:-.1em;line-height:1}
        .signal-current small{font-size:20px;letter-spacing:0;color:var(--ink)}
        .signal-price-points{max-width:560px;margin:30px auto 0;border-top:1px solid #f0c7b5}
        .signal-price-point{padding:18px 0;border-bottom:1px solid #f0c7b5;font-size:23px;font-weight:900}
        .signal-price-point strong{color:var(--accent);font-size:1.3em}
        .signal-price-lock{margin:28px 0 0!important;color:var(--blue-dark);font-size:22px;font-weight:900}
        .signal-price .signal-button{margin-top:32px;background:var(--accent);border-color:var(--accent);font-size:20px}
        .signal-price .signal-button:hover{background:#b63b1e}
        .signal-final{max-width:780px;margin:68px auto 0;text-align:center;font-size:clamp(28px,5vw,52px);font-weight:900;line-height:1.45;letter-spacing:-.06em}
        .signal-footer{padding:44px 20px;background:var(--navy);color:#fff}
        .signal-footer-inner{max-width:780px;margin:0 auto;text-align:center}
        .signal-footer p{margin:0;color:#cbd3e1;font-size:14px}
        .signal-footer nav{margin-top:20px;font-size:13px;color:#cbd3e1}
        .signal-footer nav a{display:inline-block;margin:0 8px}
        @media (max-width:700px){
            body{font-size:17px;line-height:1.82}
            .signal-header-inner{padding:15px 18px}
            .signal-hero{padding:54px 18px 70px}
            .signal-hero h1{font-size:clamp(34px,10.5vw,52px);letter-spacing:-.07em}
            .signal-lead{font-size:18px}
            .signal-hero-stats p{font-size:19px}
            .signal-hero-visual{margin-top:40px;padding:6px}
            .signal-hero-visual img{aspect-ratio:4/3}
            .signal-section,.signal-price-section{padding:72px 18px}
            .signal-intro,.signal-math-intro{font-size:19px}
            .signal-checklist li{padding:18px 0 18px 38px;font-size:18px}
            .signal-checklist li::before{top:17px}
            .signal-pain-close{font-size:21px}
            .signal-benefit h3{font-size:23px}
            .signal-math-card{padding:24px 20px}
            .signal-math-card h3{font-size:25px}
            .signal-feature{padding-top:60px}
            .signal-feature:first-of-type{margin-top:38px}
            .signal-screen{padding:5px}
            .signal-shift-contrast{padding:20px;font-size:19px}
            .signal-shift-question{margin-top:58px!important}
            .signal-shift-metric{padding:22px 16px}
            .signal-shift-metric p{font-size:18px}
            .signal-shift-cost{font-size:18px}
            .signal-shift-close{font-size:20px}
            .signal-shift-final{margin-top:44px!important;padding:25px 16px}
            .signal-price{padding:40px 18px;margin-top:32px}
            .signal-special{font-size:27px}
            .signal-current{font-size:76px}
            .signal-current small{font-size:17px}
            .signal-price-point{font-size:19px}
            .signal-price-lock{font-size:19px}
            .signal-footer nav a{margin:0 5px}
        }
    </style>
</head>
<body>
@if(request()->routeIs('landing'))
<div class="signal-page">
    <header class="signal-header">
        <div class="signal-header-inner">
            <a class="signal-brand" href="#top"><span class="signal-brand-mark"></span>SEDORI ONE</a>
            <p class="signal-header-tag">せどりを、もっと楽しく。判断を、もっと速く。</p>
        </div>
    </header>

    <main id="top">
        <section class="signal-hero">
            <div class="signal-hero-inner">
                <p class="signal-kicker">せどり実践者のための一つの商品記録</p>
                <h1><span class="hero-line">年間<span class="hero-number">364時間以上</span>の時間を節約して、</span><span class="hero-line">月<span class="hero-profit">30万円以上</span>の利益アップを目指しませんか？</span></h1>
                <p class="signal-lead">無駄な<strong>リサーチ時間・出品時間・在庫管理時間</strong>を減らして、1日1時間以上の時短ができれば、あなたのせどりはもっと楽しくなる。</p>
                <div class="signal-hero-stats"><p><strong>1日1時間</strong>の時短 × <strong>364日</strong> ＝ 年間<strong>364時間</strong></p><p>空いた時間を、仕入れと販売に使える。</p></div>
                <figure class="signal-hero-visual"><img src="{{ asset('lp-assets/sedori-signal-hero-v4.png') }}" alt="商品とパソコンとスマートフォンを使ってせどりをするイメージ" loading="eager" decoding="async" fetchpriority="high"></figure>
                <p class="signal-hero-caption">商品を見つける。相場を比べる。利益を計算する。販売後に振り返る。その流れを、一つの商品記録でつなぎます。</p>
                <div class="signal-actions"><a class="signal-button" href="{{ $hasPaidAccess ? route('products.index', ['tab' => 'home']) : ($isMember ? '#price' : route('register')) }}">{{ $hasPaidAccess ? 'ワークスペースを開く' : ($isMember ? '契約を更新する' : 'SEDORI ONEを始める') }}</a><a class="signal-button alt" href="#benefits">10のメリットを見る</a></div>
            </div>
        </section>

        <section id="problem" class="signal-section dark">
            <div class="signal-section-inner">
                <p class="signal-eyebrow">こんなお悩みはありませんか？</p>
                <h2>せどりの時間が、<br>作業だけで消えていく。</h2>
                <ol class="signal-checklist">
                    <li>商品を探すたびに、複数サイトを行ったり来たりしている。</li>
                    <li>価格、手数料、送料を別々に調べて、利益計算に時間がかかる。</li>
                    <li>仕入れるか見送るかの理由を、あとから思い出せない。</li>
                    <li>以前調べた商品を、また最初からリサーチしている。</li>
                    <li>JAN、型番、容量、色違いを取り違えそうになる。</li>
                    <li>仕入れた商品の数量と仕入れ先が、すぐに分からなくなる。</li>
                    <li>売れた商品の本当の利益が、販売後まで見えない。</li>
                    <li>商品情報を転記して、出品文章を書くのに時間がかかる。</li>
                    <li>売れ残っている商品を見つけても、次の対応を決められない。</li>
                    <li>自分が利益を出せた商品の共通点を、数字で振り返れない。</li>
                </ol>
                <p class="signal-pain-close">一つでも当てはまるなら、作業の流れを一つの商品記録にまとめるだけで、毎日のせどりは変わります。</p>
            </div>
        </section>

        <section id="benefits" class="signal-section">
            <div class="signal-section-inner">
                <p class="signal-eyebrow">SEDORI ONEでできる10のこと</p>
                <h2>悩みを、毎日の利益につながる<br>仕組みに変える。</h2>
                <p class="signal-intro">SEDORI ONEは、せどりの実践者が毎日つまずく作業を、商品ごとの記録にまとめます。探す時間、迷う時間、転記する時間を減らし、次の判断へ進みやすくします。</p>
                <div class="signal-benefits">
                    <article class="signal-benefit"><span class="signal-benefit-number">01｜商品登録</span><h3>調べる商品を、最初に一つの記録へ。</h3><p>商品名、メーカー、型番、JAN、付属品をそろえて、リサーチの起点をつくります。</p><p class="signal-benefit-result">情報を探し直す時間を減らせます。</p></article>
                    <article class="signal-benefit"><span class="signal-benefit-number">02｜JAN読み取り</span><h3>バーコードから、商品を正確に特定。</h3><p>スマートフォンでJANを読み取り、似た商品や型番違いの確認へすぐ進めます。</p><p class="signal-benefit-result">取り違えによる調査のやり直しを減らせます。</p></article>
                    <article class="signal-benefit"><span class="signal-benefit-number">03｜商品リサーチ</span><h3>国内外19サイトを、同じ商品から比較。</h3><p>登録した商品情報から公開検索ページへ進み、価格、状態、送料、販売条件を比べられます。</p><p class="signal-benefit-result">検索窓へ何度も入力する時間を減らせます。</p></article>
                    <article class="signal-benefit"><span class="signal-benefit-number">04｜利益計算</span><h3>費用込みの利益で、仕入れを判断。</h3><p>販売価格から仕入れ価格、手数料、送料、経費を引き、仕入れ上限まで確認できます。</p><p class="signal-benefit-result">感覚ではなく、数字を見て決められます。</p></article>
                    <article class="signal-benefit"><span class="signal-benefit-number">05｜調査履歴</span><h3>前回の判断を、半年後も開ける。</h3><p>確認日、価格、URL、状態、判断理由を商品ごとに残し、次のリサーチへ引き継げます。</p><p class="signal-benefit-result">同じ商品をゼロから調べ直す時間を減らせます。</p></article>
                    <article class="signal-benefit"><span class="signal-benefit-number">06｜仕入れ・在庫</span><h3>仕入れ先と在庫数を、商品単位で把握。</h3><p>仕入れ日、仕入れ価格、数量、状態を記録し、残っている商品をすぐ見つけられます。</p><p class="signal-benefit-result">在庫の見落としを減らし、次の対応を決められます。</p></article>
                    <article class="signal-benefit"><span class="signal-benefit-number">07｜売上管理</span><h3>販売後の実績利益まで、一つにつなぐ。</h3><p>販売価格、手数料、送料、経費を入力し、仕入れ前の想定と実績を比べられます。</p><p class="signal-benefit-result">利益が残った商品と残らなかった商品が分かります。</p></article>
                    <article class="signal-benefit"><span class="signal-benefit-number">08｜出品文章</span><h3>登録情報から、出品下書きへ進む。</h3><p>商品名、型番、状態、付属品をもとに、販売サイト向けのタイトルと本文を下書きできます。</p><p class="signal-benefit-result">同じ情報を何度も転記する時間を減らせます。</p></article>
                    <article class="signal-benefit"><span class="signal-benefit-number">09｜CSV出力</span><h3>商品と履歴を、自分の手元にも残す。</h3><p>積み上げた商品、仕入れ、売上、利益の記録をCSVで持ち出し、振り返りに使えます。</p><p class="signal-benefit-result">自分のデータを次の判断へ持ち運べます。</p></article>
                    <article class="signal-benefit"><span class="signal-benefit-number">10｜経営分析</span><h3>自分の実績から、次の基準を更新。</h3><p>高利益商品、長期在庫、販売実績を見て、仕入れ条件や時間の使い方を見直せます。</p><p class="signal-benefit-result">経験を、次の利益につながる基準へ変えられます。</p></article>
                </div>
            </div>
        </section>

        <section class="signal-section signal-math">
            <div class="signal-section-inner">
                <p class="signal-eyebrow">時短と利益アップの計算例</p>
                <h2>空いた時間を、<br>利益を生む行動へ。</h2>
                <p class="signal-math-intro">目標は、数字にすると毎日の行動へ落とし込めます。SEDORI ONEで作業時間を減らし、仕入れと販売に使える時間を増やします。</p>
                <div class="signal-math-list">
                    <article class="signal-math-card"><p class="signal-math-label">時短の目標</p><h3><strong>1時間</strong> × 364日 ＝ 年間<strong>364時間</strong></h3><p>1日1時間の時短が積み上がれば、年間364時間。新しい商品を探し、出品し、販売後に改善する時間へ変えられます。</p></article>
                    <article class="signal-math-card"><p class="signal-math-label">利益アップの目標 01</p><h3><strong>5,000円</strong> × 10商品 ＝ 月<strong>5万円</strong></h3><p>1商品あたり5,000円の利益を、月10商品。まずは無理なく、利益が残る商品を見つける基準をつくります。</p></article>
                    <article class="signal-math-card"><p class="signal-math-label">利益アップの目標 02</p><h3><strong>10,000円</strong> × 15商品 ＝ 月<strong>15万円</strong></h3><p>利益計算と履歴を使い、利益が残った条件を次の仕入れへ戻すことで、月15万円の目標を目指せます。</p></article>
                    <article class="signal-math-card"><p class="signal-math-label">利益アップの目標 03</p><h3><strong>15,000円</strong> × 20商品 ＝ 月<strong>30万円</strong></h3><p>リサーチ、仕入れ、出品、在庫、売上をつなぎ、月30万円以上の利益アップを目指す行動量をつくります。</p></article>
                </div>
            </div>
        </section>

        <section id="features" class="signal-section blue">
            <div class="signal-section-inner">
                <div class="signal-feature-heading">
                    <p class="signal-eyebrow">画像・動画による機能別解説</p>
                    <h2>ここから、実際の操作画面で<br>使う場面を確認できます。</h2>
                    <p>9本の操作動画で、何を入力し、どの判断が速くなるのかを機能ごとに紹介します。</p>
                </div>

                <article class="signal-feature"><p class="signal-feature-label">01｜商品登録</p><h3>まず、調べる商品を一つの記録にする。</h3><figure class="signal-screen"><img src="{{ asset('manual-screens/04-product-form.png') }}" alt="SEDORI ONEの商品登録画面" loading="lazy" decoding="async"></figure><div class="signal-video-wrap"><p class="signal-feature-video-label">操作動画｜商品登録</p><video controls playsinline preload="none" poster="{{ asset('manual-screens/04-product-form.png') }}" aria-label="商品登録の操作動画"><source src="{{ asset('lp-assets/sedori-one-feature-v5-01-product.mp4') }}" type="video/mp4">動画を再生できない場合は、上の画面と本文をご確認ください。</video></div><div class="signal-feature-text"><p>商品名、メーカー、型番、JAN、仕入れ価格を先に登録します。リサーチ途中のメモが分散しないため、あとから同じ商品を探し直す手間を減らせます。</p><p class="signal-use"><strong>得られるメリット：</strong>店舗で見つけた商品をその場で記録し、帰宅後も同じ商品からすぐ調査を続けられます。</p></div></article>

                <article class="signal-feature"><p class="signal-feature-label">02｜JAN読み取り</p><h3>バーコードから、確認する商品を特定する。</h3><figure class="signal-screen"><img src="{{ asset('manual-screens/05-barcode.png') }}" alt="SEDORI ONEのバーコード読み取り画面" loading="lazy" decoding="async"></figure><div class="signal-video-wrap"><p class="signal-feature-video-label">操作動画｜JAN読み取り</p><video controls playsinline preload="none" poster="{{ asset('manual-screens/05-barcode.png') }}" aria-label="JAN読み取りの操作動画"><source src="{{ asset('lp-assets/sedori-one-feature-v5-02-barcode.mp4') }}" type="video/mp4">動画を再生できない場合は、上の画面と本文をご確認ください。</video></div><div class="signal-feature-text"><p>JANコードがある商品はカメラで読み取り、商品情報の確認へ進みます。読み取りにくい場合はコードを手入力して続けられます。</p><p class="signal-use"><strong>得られるメリット：</strong>商品名だけで調べると起きやすい型番違いを減らし、調査のやり直しを防ぎます。</p></div></article>

                <article class="signal-feature"><p class="signal-feature-label">03｜商品リサーチ</p><h3>19サイトの公開ページを、同じ商品から比べる。</h3><figure class="signal-screen"><img src="{{ asset('manual-screens/02-market.png') }}" alt="SEDORI ONEの商品詳細と販売サイト検索画面" loading="lazy" decoding="async"></figure><div class="signal-video-wrap"><p class="signal-feature-video-label">操作動画｜商品リサーチ</p><video controls playsinline preload="none" poster="{{ asset('manual-screens/02-market.png') }}" aria-label="商品リサーチの操作動画"><source src="{{ asset('lp-assets/sedori-one-feature-v5-03-research.mp4') }}" type="video/mp4">動画を再生できない場合は、上の画面と本文をご確認ください。</video></div><div class="signal-feature-text"><p>商品名、メーカー、型番、JANを起点に、対応する公開検索ページへ進みます。価格だけでなく、状態、送料、販売条件を同じ商品記録へ残します。</p><p class="signal-use"><strong>得られるメリット：</strong>検索語を何度も入力せず、比較する時間を短くして判断へ進めます。</p></div></article>

                <article class="signal-feature"><p class="signal-feature-label">04｜利益計算</p><h3>費用を入れて、買うか見送るかを決める。</h3><figure class="signal-screen"><img src="{{ asset('manual-screens/07-profit.png') }}" alt="SEDORI ONEの利益計算画面" loading="lazy" decoding="async"></figure><div class="signal-video-wrap"><p class="signal-feature-video-label">操作動画｜利益計算</p><video controls playsinline preload="none" poster="{{ asset('manual-screens/07-profit.png') }}" aria-label="利益計算の操作動画"><source src="{{ asset('lp-assets/sedori-one-feature-v5-04-profit.mp4') }}" type="video/mp4">動画を再生できない場合は、上の画面と本文をご確認ください。</video></div><div class="signal-feature-text"><p>販売価格、仕入れ価格、販売手数料、送料などを入力し、費用を引いたあとの利益と仕入れ上限を確認します。</p><p class="signal-use"><strong>得られるメリット：</strong>利益が出そうという感覚だけで仕入れず、数字を見て判断できます。</p></div></article>

                <article class="signal-feature"><p class="signal-feature-label">05｜調査履歴</p><h3>前回の判断を、半年後も開ける。</h3><figure class="signal-screen"><img src="{{ asset('manual-screens/08-history.png') }}" alt="SEDORI ONEの調査履歴画面" loading="lazy" decoding="async"></figure><div class="signal-video-wrap"><p class="signal-feature-video-label">操作動画｜調査履歴</p><video controls playsinline preload="none" poster="{{ asset('manual-screens/08-history.png') }}" aria-label="調査履歴の操作動画"><source src="{{ asset('lp-assets/sedori-one-feature-v5-05-history.mp4') }}" type="video/mp4">動画を再生できない場合は、上の画面と本文をご確認ください。</video></div><div class="signal-feature-text"><p>確認日、価格、状態、URL、判断理由を履歴として残します。前回の調査を開き、新しい相場と比べながら再検討できます。</p><p class="signal-use"><strong>得られるメリット：</strong>同じ商品をゼロから調べ直さず、過去の判断を次の仕入れに使えます。</p></div></article>

                <article class="signal-feature"><p class="signal-feature-label">06｜仕入れ・在庫管理</p><h3>仕入れ先と在庫数を、同じ商品で追う。</h3><figure class="signal-screen"><img src="{{ asset('manual-screens/03-management.png') }}" alt="SEDORI ONEの仕入れ在庫管理画面" loading="lazy" decoding="async"></figure><div class="signal-video-wrap"><p class="signal-feature-video-label">操作動画｜在庫管理</p><video controls playsinline preload="none" poster="{{ asset('manual-screens/03-management.png') }}" aria-label="在庫管理の操作動画"><source src="{{ asset('lp-assets/sedori-one-feature-v5-06-inventory.mp4') }}" type="video/mp4">動画を再生できない場合は、上の画面と本文をご確認ください。</video></div><div class="signal-feature-text"><p>仕入れ日、仕入れ価格、数量、状態を登録し、残っている商品を商品単位で確認します。</p><p class="signal-use"><strong>得られるメリット：</strong>別の表へ転記せず、月末に残った商品へ値下げや再出品などの対応を決められます。</p></div></article>

                <article class="signal-feature"><p class="signal-feature-label">07｜売上管理</p><h3>販売後の実績利益まで、一つにつなぐ。</h3><figure class="signal-screen"><img src="{{ asset('manual-screens/03-management.png') }}" alt="SEDORI ONEの売上管理画面" loading="lazy" decoding="async"></figure><div class="signal-video-wrap"><p class="signal-feature-video-label">操作動画｜売上管理</p><video controls playsinline preload="none" poster="{{ asset('manual-screens/03-management.png') }}" aria-label="売上管理の操作動画"><source src="{{ asset('lp-assets/sedori-one-feature-v5-07-sales.mp4') }}" type="video/mp4">動画を再生できない場合は、上の画面と本文をご確認ください。</video></div><div class="signal-feature-text"><p>販売価格、数量、販売手数料、送料、経費を入力し、仕入れ前の想定利益と販売後の実績利益を比べます。</p><p class="signal-use"><strong>得られるメリット：</strong>利益が残った商品と残らなかった商品の違いを、次の仕入れ基準へ戻せます。</p></div></article>

                <article class="signal-feature"><p class="signal-feature-label">08｜出品文章</p><h3>登録情報から、出品下書きへ進める。</h3><figure class="signal-screen"><img src="{{ asset('manual-screens/10-listings.png') }}" alt="SEDORI ONEの出品文章作成画面" loading="lazy" decoding="async"></figure><div class="signal-video-wrap"><p class="signal-feature-video-label">操作動画｜出品文章</p><video controls playsinline preload="none" poster="{{ asset('manual-screens/10-listings.png') }}" aria-label="出品文章の操作動画"><source src="{{ asset('lp-assets/sedori-one-feature-v5-08-listing.mp4') }}" type="video/mp4">動画を再生できない場合は、上の画面と本文をご確認ください。</video></div><div class="signal-feature-text"><p>商品名、型番、状態、付属品など、商品記録に残した情報からタイトルと本文の下書きを作ります。</p><p class="signal-use"><strong>得られるメリット：</strong>リサーチ後の転記を減らし、出品準備へすぐ進めます。</p></div></article>

                <article class="signal-feature"><p class="signal-feature-label">09｜経営分析</p><h3>高利益商品と長期在庫を、次の判断へ戻す。</h3><figure class="signal-screen"><img src="{{ asset('manual-screens/11-analysis.png') }}" alt="SEDORI ONEの経営分析画面" loading="lazy" decoding="async"></figure><div class="signal-video-wrap"><p class="signal-feature-video-label">操作動画｜経営分析</p><video controls playsinline preload="none" poster="{{ asset('manual-screens/11-analysis.png') }}" aria-label="経営分析の操作動画"><source src="{{ asset('lp-assets/sedori-one-feature-v5-09-analysis.mp4') }}" type="video/mp4">動画を再生できない場合は、上の画面と本文をご確認ください。</video></div><div class="signal-feature-text"><p>売上、利益、在庫、販売実績を振り返り、利益が出た条件や売れ残った条件を確認します。履歴とCSVも次の仕入れ基準に使えます。</p><p class="signal-use"><strong>得られるメリット：</strong>今日の経験を、半年後も使える自分専用の判断データへ変えられます。</p></div></article>
            </div>
        </section>

        <section class="signal-section signal-shift-section">
            <div class="signal-section-inner">
                <h2>これからのせどりは、<br>AIとデータを活用する時代へ</h2>
                <div class="signal-shift-copy">
                    <p>これからの時代、今までと同じやり方で同じ作業を繰り返しているだけでは、ライバルとの差は広がっていきます。</p>
                    <p class="signal-shift-contrast">AIを活用する人と、活用しない人。</p>
                    <p class="signal-shift-contrast">データを蓄積する人と、毎回ゼロから調べ直す人。</p>
                    <p class="signal-shift-contrast">便利なツールを使って効率化する人と、すべてを手作業で続ける人。</p>
                    <p>その差は、半年後、1年後、3年後と積み重なっていきます。</p>
                    <p>これからは、長時間働くことよりも、限られた時間でどれだけ利益を生み出せるかが重要です。</p>
                </div>

                <h2 class="signal-shift-question">1年後、あなたは今と同じせどりを続けていたいですか？</h2>
                <div class="signal-shift-metric">
                    <p><strong>1日1時間の時短で年間364時間。</strong><br><strong>3年間なら1,092時間。</strong></p>
                </div>
                <p class="signal-shift-copy">この時間を新たな仕入れや販路開拓に使えたら、あなたのせどりはどれほど変わるでしょうか？</p>
                <div class="signal-shift-metric">
                    <p>さらに、1日10商品のリサーチデータを蓄積すれば、</p>
                    <p><strong>1年間で3,650件、<br>3年間で10,950件。</strong></p>
                </div>
                <p class="signal-shift-copy">誰にも真似できない、あなた自身の経験と知識が詰まった商品データベースが完成します。</p>
                <p class="signal-shift-cost">その環境を手に入れるための費用は、<strong>1日あたりわずか約99円。</strong></p>
                <p class="signal-shift-copy">月に1商品、3,000円の利益が出る商品を多く販売できれば、月額利用料を上回ります。</p>
                <p class="signal-shift-close">時代の変化を待つ側になるのか、時代の変化を自分のビジネスに活かす側になるのか。</p>
                <p class="signal-shift-close">せどりをもっと楽しく、もっと効率的に、そしてもっと利益を追求できるビジネスへ。</p>
                <p class="signal-shift-close">あなたのせどりを変える第一歩を、今日から踏み出してみませんか？</p>
                <p class="signal-shift-final">決断力は成功者の必須条件です。</p>
            </div>
        </section>

        <section id="price" class="signal-price-section">
            <div class="signal-section-inner">
                <p class="signal-eyebrow">今すぐ始める</p>
                <h2>毎日の1時間を、<br>利益を生む時間へ。</h2>
                <div class="signal-price">
                    <p class="signal-special">14日間無料でお試し</p>
                    <p class="signal-old"><s>通常月額3,980円（税込）</s> → <strong style="color:var(--accent)">今だけ月額2,980円（税込）</strong><br>14日間は無料。無料期間終了後は月額2,980円（税込）を自動請求</p>
                    <p class="signal-current"><strong>2,980</strong><small>円（税込）/月</small></p>
                    <div class="signal-price-points"><p class="signal-price-point"><strong>1日あたり約99円</strong></p><p class="signal-price-point"><strong>年間12,000円お得</strong></p></div>
                    <p class="signal-price-lock">14日間の無料期間中に解約すれば請求なし</p>
                    @if($hasPaidAccess)
                        <a class="signal-button" href="{{ route('products.index', ['tab' => 'home']) }}">ワークスペースを開く</a>
                    @elseif($isMember)
                        <form method="post" action="{{ $checkoutRoute }}">@csrf<button class="signal-button" type="submit">14日間無料で始める</button></form>
                    @else
                        <a class="signal-button" href="{{ route('register') }}">14日間無料で始める</a>
                    @endif
                </div>
                <p class="signal-final">決断力は成功者の必須条件です。</p>
            </div>
        </section>
    </main>

    <footer class="signal-footer"><div class="signal-footer-inner"><p>SEDORI ONE｜せどりを、もっと楽しく。判断を、もっと速く。</p><nav aria-label="法定ページ"><a href="{{ route('contact') }}">お問い合わせ</a><a href="{{ route('legal.commercial') }}">特商法表記</a><a href="{{ route('legal.terms') }}">利用規約</a><a href="{{ route('legal.privacy') }}">プライバシー</a><a href="{{ route('manual.index') }}">操作マニュアル</a></nav></div></footer>
</div>
@else
<main class="signal-section" id="top">
    <div class="signal-section-inner">
        <p class="signal-eyebrow">SEDORI ONE TOP</p>
        <h1>せどりを、もっと楽しく。<br>判断を、もっと速く。</h1>
        <p class="signal-lead">商品リサーチ、管理、分析、使い方へのリンクをここにまとめています。</p>
        <nav class="top-links" aria-label="SEDORI ONE機能リンク">
            <a href="https://sedori.furou.biz/products?tab=home">ホーム</a><a href="https://sedori.furou.biz/products?tab=research">商品リサーチ</a><a href="https://sedori.furou.biz/products?tab=market">相場分析</a><a href="https://sedori.furou.biz/products?tab=profit">利益計算</a><a href="https://sedori.furou.biz/products?tab=manage">商品管理</a><a href="https://sedori.furou.biz/products?tab=history">調査履歴</a><a href="https://sedori.furou.biz/management?tab=inventory">在庫管理</a><a href="https://sedori.furou.biz/management?tab=sales">売上管理</a><a href="https://sedori.furou.biz/management?tab=suppliers">仕入れ先</a><a href="https://sedori.furou.biz/management?tab=aging">長期在庫</a><a href="https://sedori.furou.biz/management?tab=listings">出品文章</a><a href="https://sedori.furou.biz/management?tab=barcode">バーコード</a><a href="https://sedori.furou.biz/management?tab=ranking">高利益商品</a><a href="https://sedori.furou.biz/management?tab=analysis">経営分析</a><a href="https://sedori.furou.biz/manual">使い方</a><a href="https://sedori.furou.biz/billing">アカウント設定</a>
        </nav>
    </div>
</main>
@endif
</body>
</html>
