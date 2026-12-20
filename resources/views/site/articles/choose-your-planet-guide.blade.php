@extends('site.layout')
@section('title', 'How to Read the Clues in Choose Your Planet | Saagar Verma')
@section('og_title', 'How to Read the Clues in Choose Your Planet')
@section('description', 'A spoiler-free guide to Choose Your Planet from Quiet Worlds: how the daily planets work, how endings and keepsakes are decided, and a calm way to read the clues and pick the safe world more often.')
@section('path', '/articles/choose-your-planet-guide')
@section('og_image', 'https://saagarverma.com/quiet-worlds/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">Every day, Choose Your Planet shows four cosy worlds and tells you that exactly one of them is safe. You cannot know for sure which one from the cards alone, but you can get much better at guessing, and even a wrong pick can usually be survived. The trick is to treat the whole year as a reading test: the planet keeps telling you its rule, and the players who listen do best.</p>

<h2>How a day works</h2>
<p>At midnight UTC, four new planets drop, the same four for everyone in the world. Each one has a picture, a name and a single line promising something lovely: a cabin, a warm sea, a friendly animal. One of the four is the safe planet. The other three each hide a secret, and some secrets are far more dangerous than others. The order of the four cards is shuffled every day, so the position of a card tells you nothing.</p>
<p>Once you pick, you live there for a year. Three times, at around day 40, day 150 and day 300, something happens and you choose what to do from two or three options. On day 365 you learn how your year ended, the planet's secret, the rule that would have kept you safe, and a danger rating from one to five blocks.</p>
<p>Only your first planet each day counts. Replays, past days and free play are practice, which is worth knowing before you start: if you want to experiment, do it after your real pick.</p>

<h2>How endings are decided</h2>
<p>Every planet has one rule. Each of your three choices either follows that rule or slips. What happens at the end depends on two things: what kind of planet you chose, and how many times you slipped.</p>

<figure class="fig">
<svg viewBox="0 0 600 300" role="img" aria-labelledby="qw1t"><title id="qw1t">A table of endings. Safe planet: no slips thrive, one slip survive, two or more slips survive. Risky planet: no slips survive, one slip survive, two or more slips lost. Doomed planet: no slips survive, one slip lost, two or more slips lost.</title>
<text class="t-strong" x="262" y="36" text-anchor="middle" font-size="19">0 slips</text>
<text class="t-strong" x="392" y="36" text-anchor="middle" font-size="19">1 slip</text>
<text class="t-strong" x="522" y="36" text-anchor="middle" font-size="19">2 or 3</text>
<text class="t-strong" x="24" y="94" font-size="20">Safe</text>
<text class="t-strong" x="24" y="174" font-size="20">Risky</text>
<text class="t-strong" x="24" y="254" font-size="20">Doomed</text>
<rect class="acc" x="204" y="60" width="116" height="56" rx="10" stroke-width="3"/><text class="t-acc" x="262" y="95" text-anchor="middle" font-size="20">Thrive &#9733;</text>
<rect class="ln" x="334" y="60" width="116" height="56" rx="10" stroke-width="2"/><text x="392" y="95" text-anchor="middle" font-size="20">Survive</text>
<rect class="ln" x="464" y="60" width="116" height="56" rx="10" stroke-width="2"/><text x="522" y="95" text-anchor="middle" font-size="20">Survive</text>
<rect class="acc" x="204" y="140" width="116" height="56" rx="10" stroke-width="3"/><text class="t-acc" x="262" y="175" text-anchor="middle" font-size="20">Survive &#9733;</text>
<rect class="acc" x="334" y="140" width="116" height="56" rx="10" stroke-width="3"/><text class="t-acc" x="392" y="175" text-anchor="middle" font-size="20">Survive &#9733;</text>
<rect class="ln-soft" x="464" y="140" width="116" height="56" rx="10" stroke-width="2"/><text x="522" y="175" text-anchor="middle" font-size="20">Lost</text>
<rect class="acc" x="204" y="220" width="116" height="56" rx="10" stroke-width="3"/><text class="t-acc" x="262" y="255" text-anchor="middle" font-size="20">Survive &#9733;</text>
<rect class="ln-soft" x="334" y="220" width="116" height="56" rx="10" stroke-width="2"/><text x="392" y="255" text-anchor="middle" font-size="20">Lost</text>
<rect class="ln-soft" x="464" y="220" width="116" height="56" rx="10" stroke-width="2"/><text x="522" y="255" text-anchor="middle" font-size="20">Lost</text>
</svg>
<figcaption>How each kind of planet treats slips. Gold boxes with a star are that planet's best ending, which is what finds its keepsake on the day it drops.</figcaption>
</figure>

<ul>
  <li><strong>The safe planet forgives everything.</strong> Follow its rule all year and you thrive. Slip, even every time, and you still survive.</li>
  <li><strong>Risky planets forgive one slip.</strong> Two or more and you do not make it.</li>
  <li><strong>Doomed planets forgive nothing.</strong> But a player who follows the rule all three times still gets through the year.</li>
</ul>
<p>A couple of planets work slightly differently: on them a perfect year thrives, one slip survives and more than that does not.</p>
<p>The table has one very useful consequence. <strong>Reading the clues during the year matters as much as the first pick.</strong> A careful player on a doomed planet survives; a careless player on a risky one does not. Even if you are not sure you chose well, play the year as if you are on the most dangerous world in the set.</p>

<h2>Keepsakes</h2>
<p>Every planet hides one small keepsake. You find it only by reaching that planet's best ending on the day it drops: thriving on the safe planet, or surviving anywhere else. When you find one, its rarity (common, rare, epic or legendary) is rolled once and kept forever, and more dangerous planets roll the rarer ones more often. Your shelf lives in your browser, and a save code under More moves it to another phone.</p>
<p>Notice what this means for the safe planet. You need a perfect year there to earn its keepsake, while on a risky planet one slip is allowed. Picking the safe world is not the end of the job.</p>

<h2>Reading the four cards</h2>
<p>The promise on each card is written to sound lovely, so the words themselves are a weak guide. Across the whole game, for example, the word "warm" appears in the promises of safe planets and doomed planets alike. Instead of reacting to nice words, ask a few questions:</p>
<ul>
  <li><strong>Is it too perfect?</strong> Promises of something that never ends, never closes or costs nothing are worth a second look. Endless good things are a classic set-up for a catch.</li>
  <li><strong>Is it a bit odd already?</strong> A world that sounds slightly silly or awkward is sometimes the gentle one. Many safe planets have a secret that is more inconvenient than dangerous: an animal that will not leave you alone, a habit you have to keep up, a nuisance you learn to live with.</li>
  <li><strong>Who else is there?</strong> Friendly animals, neighbours and helpers are common on safe worlds. Things that watch, count, wait or come closer at night are common on the others.</li>
  <li><strong>What does the picture show?</strong> The pictures come from the same 3D scenes as the Quiet Worlds episodes. Lighting, empty spaces and what sits at the edge of the frame can tell you something the sentence does not.</li>
</ul>
<p>None of these is a rule. They are habits that tilt the odds. The game is designed so that the safe planet is not always the most obvious one.</p>

<h2>Reading the year</h2>
<p>This is where most years are won or lost. Every planet gives you clues about its secret before it asks you to choose, and the right option nearly always follows from something you have already been told.</p>
<ul>
  <li><strong>Notes and signs are the rule in disguise.</strong> If your hut has a label on a can, a note on the wall or a sign by the door, it is there for a reason. The option that does what the note says is usually the safe one.</li>
  <li><strong>Watch for small changes.</strong> If something is a little different from last time (a number is one higher, a sound has stopped, a colour has changed), the planet is telling you its secret is close. Slow down.</li>
  <li><strong>Be kind and be careful.</strong> On the gentle worlds, the right answer often involves accepting the odd local custom rather than fighting it. On the dangerous ones, it often means staying put, staying quiet or not going to look.</li>
  <li><strong>Be wary of "later".</strong> Options that put things off, such as finishing a treat first or taking a nap before a chore, are frequently the slip.</li>
  <li><strong>The order of options is mixed.</strong> The right answer is not always first or last, so read all of them.</li>
</ul>
<p>After each choice you also see what share of players picked the same, once enough people have played that day. It is interesting, but it is not a hint: the crowd is often split, and sometimes the crowd is wrong.</p>

<h2>Practise without pressure</h2>
<p>Two modes are useful for getting better. <strong>Past planets</strong> lists every earlier day, so you can replay sets you missed. <strong>Free play</strong> deals four random planets as often as you like and counts how many years in a row you survive. Neither finds keepsakes, but both teach you how the game writes its clues, and that is the skill that carries over to tomorrow's real pick.</p>
<p>If you enjoy the science side, the article on whether a planet could really be safe looks at the real conditions a world would need: temperature, air, gravity, radiation and the length of the day.</p>

<div class="try">
  <p><strong>Try it yourself.</strong> Today's four planets are waiting. Pick the one you trust, then read the year carefully.</p>
  <a class="go" href="/quiet-worlds/">Play Choose Your Planet</a>
  <a class="go alt" href="https://www.youtube.com/@myquietworlds" rel="noopener" target="_blank">Watch Quiet Worlds</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/can-a-planet-really-be-safe">Can a planet really be safe?</a></li>
  <li><a href="/articles/how-likely-is-a-perfect-tie">How likely is a perfect tie?</a></li>
  <li><a href="/articles/chaos-order-and-emergence">Chaos, order and emergence</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>The rules for days, endings, keepsakes, past planets and free play described here are taken from the game itself: <a href="/quiet-worlds/">Choose Your Planet on this site</a>, including its "How to play" section and keepsake shelf.</li>
  <li>The comparison of words in planet promises was counted from the game's full list of planets.</li>
</ol>
</article>
@include('site.articles._end')
@endsection
