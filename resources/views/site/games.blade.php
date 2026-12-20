@php
    $games = config('games', []);
@endphp
@extends('site.layout')
@section('title', 'Free Browser Games: Physics Puzzles and Simulations | Saagar Verma')
@section('og_title', 'Free Physics Games')
@section('description', 'Four free browser games from my YouTube channels: 1 Ball → 10,000, the Metronome Sync Game, Choose Your Planet and Protect Pumpkin!, with how-to-play guides and the science behind each one.')
@section('path', '/games')
@section('og_image', 'https://saagarverma.com/bump-theory/og.png')
@section('main_class', 'hub')
@section('head')
@if (count($games))
<link rel="preload" as="image" href="/images/games/{{ $games[0]['slug'] }}.webp" type="image/webp">
@endif
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Free browser games by Saagar Verma',
    'itemListElement' => array_map(fn ($g, $i) => [
        '@type' => 'ListItem',
        'position' => $i + 1,
        'url' => 'https://saagarverma.com'.$g['url'],
        'name' => $g['title'],
    ], $games, array_keys($games)),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endsection
@section('styles')
:root { --maxw: 1080px; }
.hub { padding-top: 22px; }
.hero h1 { font-size: clamp(32px, 8.5vw, 52px); line-height: 1.05; letter-spacing: -1px; margin: 0; }
.hero h1 span { color: var(--gold); }
.hero p { margin: 10px 0 0; color: var(--muted); font-size: 16px; max-width: 600px; line-height: 1.55; }
.count { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 12px; font: 700 12px/1 var(--head); letter-spacing: 2px; color: var(--dim); text-transform: uppercase; }
.count i { width: 8px; height: 8px; border-radius: 50%; background: #4ade80; box-shadow: 0 0 10px #4ade80; }
.games { list-style: none; margin: 22px 0 0; padding: 0; display: grid; grid-template-columns: 1fr; gap: 16px; }
@media (min-width: 640px) { .games { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; } }
@media (min-width: 1000px) { .games { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
.game { position: relative; background: var(--panel); border: 1px solid var(--line); border-radius: 18px; overflow: hidden; display: flex; flex-direction: column;
        transition: border-color .15s, transform .15s; }
@media (hover: hover) { .game:hover { border-color: var(--accent, var(--gold)); transform: translateY(-2px); } }
.game:active { transform: scale(.99); }
.game:focus-within { border-color: var(--accent, var(--gold)); }
.thumb { display: block; aspect-ratio: 16 / 9; background: #07080b linear-gradient(135deg, var(--accent, var(--gold)) -60%, #07080b 70%); border-bottom: 1px solid var(--line); }
.thumb img { display: block; width: 100%; height: 100%; object-fit: cover; }
.gbody { padding: 14px 16px 16px; display: flex; flex-direction: column; gap: 8px; flex: 1; }
.chan { display: flex; align-items: center; gap: 8px; font: 700 12px/1 var(--head); letter-spacing: 2px; text-transform: uppercase; color: var(--dim); }
.chan i { width: 8px; height: 8px; border-radius: 50%; background: var(--accent, var(--gold)); flex: 0 0 auto; }
.game h2 { margin: 0; font: 700 22px/1.2 var(--head); }
.game h2 a { color: var(--text); text-decoration: none; }
.game h2 a::after { content: ""; position: absolute; inset: 0; z-index: 1; border-radius: 18px; }
.game h2 a:focus-visible { outline: none; }
.game p { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.5; flex: 1; }
.tags { display: flex; gap: 6px; flex-wrap: wrap; }
.tags span { font-size: 12px; line-height: 1; color: var(--muted); border: 1px solid var(--line); border-radius: 999px; padding: 6px 10px; }
.play { margin-top: 6px; display: flex; align-items: center; justify-content: center; gap: 8px; min-height: 50px; padding: 0 22px; border-radius: 14px;
        background: var(--accent, var(--gold)); color: #1a1406; font: 700 17px/1 var(--head); }
.play svg { width: 16px; height: 16px; }
.about { margin: 36px 0 0; color: var(--muted); max-width: 720px; font-size: 16px; }
.about h2 { color: var(--text); font-size: 20px; margin: 0 0 8px; }
.about h3 { color: var(--text); font-size: 17px; margin: 22px 0 6px; }
.about p { margin: 0 0 12px; }
.ad-wrap { margin: 24px 0 0; }
.ad-slot { min-height: 0; }
@endsection
@section('content')
<section class="hero">
  <div class="count"><i></i>{{ count($games) }} free {{ count($games) === 1 ? 'game' : 'games' }} &middot; no download</div>
  <h1>Free <span>physics games</span></h1>
  <p>Playable versions of the simulations from my YouTube channels. Every game runs in your browser on phone or computer, with no account.</p>
</section>

<ul class="games">
  @foreach ($games as $i => $game)
    <li class="game" style="--accent: {{ $game['accent'] ?? '#ffcc33' }}">
      <div class="thumb">
        <picture>
          <source srcset="/images/games/{{ $game['slug'] }}.webp" type="image/webp">
          <img src="/images/games/{{ $game['slug'] }}.jpg" alt="" width="640" height="360" @if ($i > 1) loading="lazy" @endif decoding="async">
        </picture>
      </div>
      <div class="gbody">
        <div class="chan"><i></i>{{ $game['channel'] }}</div>
        <h2><a href="{{ $game['url'] }}">{{ $game['title'] }}</a></h2>
        <p>{{ $game['description'] }}</p>
        @if (! empty($game['tags']))
          <div class="tags">@foreach ($game['tags'] as $tag)<span>{{ $tag }}</span>@endforeach</div>
        @endif
        <span class="play" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 4.5v15l13-7.5z"/></svg>Play</span>
      </div>
    </li>
  @endforeach
</ul>

<!-- AdSense slot -->
<div class="ad-wrap"><div class="ad-slot" id="ad-slot" aria-hidden="true"></div></div>

<section class="about">
  <h2>About these games</h2>
  <p>Each game grew out of one of my YouTube channels and uses the same code, or the same physics, as the videos. They are free, run in any modern browser on a phone or computer, and need no account or download. Progress is saved only in your browser. Every game page has a full guide below the game, and the articles linked here go deeper into the science.</p>

  <h3>1 Ball &rarr; 10,000 (Bump Theory)</h3>
  <p>A physics puzzle. You drag multiplier gates, walls, bumpers and pegs onto the board, then drop a single ball. A ball that crosses a x10 gate becomes ten balls, and each ball can use each gate once, so the order and position of your gates decide the final count. Lava subtracts any ball it touches. There are 36 levels, a sandbox with mega gates and a daily puzzle that is the same for everyone.</p>
  <p><strong>Good first tip:</strong> put small gates near the top where the stream is narrow and save the biggest gate for the bottom. Read <a href="/articles/1-ball-to-10000-strategy-guide">the strategy guide</a> or <a href="/articles/maths-of-1-ball-to-10000">the maths of 1 ball becoming 10,000</a>.</p>

  <h3>Metronome Sync Game (Chaos to Order)</h3>
  <p>A real-physics simulation of up to 100 metronomes standing on one board that can roll. Start them at random and they drift into step on their own, because every swing pushes the board and the board pushes back on every metronome. Buttons let you nudge or shake the board, flip metronomes, add a heavy one or load the board with weights, and the challenges ask you to break ties and beat the clock.</p>
  <p><strong>Good first tip:</strong> in a stuck tie, break the symmetry. Flip or lift a few metronomes from one team and the board starts to move again. See <a href="/articles/metronome-sync-game-guide">how to beat every challenge</a> and <a href="/articles/why-metronomes-sync">why metronomes sync</a>.</p>

  <h3>Choose Your Planet (Quiet Worlds)</h3>
  <p>A calm daily mystery. Four new planets appear every day at midnight UTC, the same four for everyone, and exactly one is safe. You pick a world, make three choices during the year and find out on day 365 whether you thrived, survived or didn't make it, and what the planet was hiding.</p>
  <p><strong>Good first tip:</strong> a promise that sounds too perfect is often a warning, and notes or habits mentioned during the year are clues to the planet's rule. Read <a href="/articles/choose-your-planet-guide">how to read the clues</a> and <a href="/articles/can-a-planet-really-be-safe">can a planet really be safe?</a></p>

  <h3>Protect Pumpkin! (Swipe Theory)</h3>
  <p>A quick arcade game for all ages. Keep a finger on the screen to move a shield and protect Pumpkin the cat from rain, hail, meteors, lava and worse, while letting the golden fish through for a snack. There are 12 worlds of 3 levels each, a daily level and an Endless mode that speeds up as it goes.</p>
  <p><strong>Good first tip:</strong> keep the shield close to Pumpkin's head, because short moves are quicker than long ones. See <a href="/articles/protect-pumpkin-guide">tips for every world</a> and <a href="/articles/how-fast-is-reaction-time">how fast reaction time really is</a>.</p>

  <h3>Fair play and privacy</h3>
  <p>There are no paid retries, loot boxes or accounts. We count anonymous plays to learn which levels are too hard, with no cookies and no names. Ads shown on these pages are served by Google; see the <a href="/privacy">privacy policy</a>.</p>
  <p>Have an idea for the next game? Use the Suggestions box on any game page, or <a href="/contact">get in touch</a>. For more reading, browse <a href="/articles">all articles</a>.</p>
</section>
@endsection
