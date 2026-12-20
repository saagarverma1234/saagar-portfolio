@extends('site.layout')
@section('title', '1 Ball to 10,000: A Strategy Guide for Three Stars | Saagar Verma')
@section('og_title', '1 Ball to 10,000: A Strategy Guide for Three Stars')
@section('description', 'A practical way to plan any level of 1 Ball to 10,000: read the level, order your gates, funnel the spray, protect the stream from lava and time the moving pieces.')
@section('path', '/articles/1-ball-to-10000-strategy-guide')
@section('og_image', 'https://saagarverma.com/bump-theory/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">Most levels in 1 Ball &rarr; 10,000 are not won by luck. The game is deterministic: the same layout gives the same count every time, so every failed drop tells you something. This guide is a method for using that information, plus specific advice for the levels where players get stuck most.</p>

<h2>First, know what the game rewards</h2>
<p>Each of the 36 levels has three targets. Reach the first and you get one star, which is enough to unlock the next level. The second and third targets ask for more balls. The counter at the top is exact: one ball times every split, minus every ball that touches lava.</p>
<p>Two rules shape almost every decision:</p>
<ul>
  <li><strong>Each ball can use each gate once.</strong> A ball that bounces back up through a x3 gate does not split again, and neither do the balls it already split into. So you cannot farm a single gate by bouncing balls through it.</li>
  <li><strong>Bigger gates spray wider.</strong> When a ball splits, its children fan out in a spray. In the game's code the spray is about 16&deg; either side for a x2 gate, 19&deg; for x3, 25&deg; for x5 and 30&deg; for x10 and above. A wide spray is hard for the next gate to catch.</li>
</ul>
<p>If you want the arithmetic behind gate order and partial catches, the <a href="/articles/maths-of-1-ball-to-10000">maths article</a> covers it. Here we stay practical.</p>

<h2>A five-step routine for any level</h2>
<h3>1. Drop once with nothing placed</h3>
<p>Before you place a single piece, press DROP. Watch where the ball goes. On a level like <strong>Ramp</strong> or <strong>Lava maze</strong> the ball does not fall straight; it rolls, bounces off fixed walls and follows a path you need to see before you plan. This costs nothing, because a miss with no pieces placed only shows you the route.</p>

<h3>2. Count your multipliers</h3>
<p>Multiply every gate in your tray together. That product is roughly the best you can hope for if every ball goes through every gate. On <strong>Light zigzag</strong> you get a x5, a x4 and a x3, so the ceiling is 60. The three-star target is 53. That tells you the design: nearly every ball must pass through all three gates, and you can afford to lose only a few.</p>
<p>On other levels the three-star target is far below the product, which means the designer expects a messy spray and you can relax a little. Comparing the two numbers takes ten seconds and tells you how precise you need to be.</p>

<h3>3. Small gates first, big gates last</h3>
<p>Because spray width grows with the multiplier, put the smallest gates near the top, where there are few balls and a narrow stream. Save the x10 (or x20 in the finale) for the bottom, where nothing below has to catch its wide spray. The product is the same in any order; the number of balls that actually reach each gate is not.</p>

<h3>4. Close the spray before the next gate</h3>
<p>Walls are your funnels. Two walls angled into a V just above a gate squeeze a fan of balls back into a narrow stream. This is the single most useful shape in the game, and the level called <strong>Funnel</strong> exists to teach it.</p>

<figure class="fig">
<svg viewBox="0 0 600 330" role="img" aria-labelledby="sg1t"><title id="sg1t">Left: a spray from a x3 gate misses most of a x5 gate below. Right: two walls in a V funnel the spray into the x5 gate.</title>
<text class="t-strong" x="150" y="28" text-anchor="middle" font-size="22">No funnel</text>
<rect class="acc2" x="110" y="70" width="80" height="12" rx="4" stroke-width="3"/><text class="t-acc2" x="150" y="62" text-anchor="middle" font-size="18">x3</text>
<line class="ln" x1="150" y1="82" x2="150" y2="250" stroke-width="2" stroke-dasharray="5 5"/>
<line class="ln" x1="150" y1="82" x2="80" y2="290" stroke-width="2" stroke-dasharray="5 5"/>
<line class="ln" x1="150" y1="82" x2="220" y2="290" stroke-width="2" stroke-dasharray="5 5"/>
<rect class="acc" x="120" y="250" width="60" height="12" rx="4" stroke-width="3"/><text class="t-acc" x="150" y="284" text-anchor="middle" font-size="18">x5</text>
<text x="150" y="318" text-anchor="middle" font-size="18">1 of 3 balls hits: 5 + 2 = 7</text>
<text class="t-strong" x="450" y="28" text-anchor="middle" font-size="22">With a funnel</text>
<rect class="acc2" x="410" y="70" width="80" height="12" rx="4" stroke-width="3"/><text class="t-acc2" x="450" y="62" text-anchor="middle" font-size="18">x3</text>
<line class="ln" x1="450" y1="82" x2="450" y2="250" stroke-width="2" stroke-dasharray="5 5"/>
<polyline class="ln" points="450,82 395,170 432,232 440,250" stroke-width="2" stroke-dasharray="5 5"/>
<polyline class="ln" points="450,82 505,170 468,232 460,250" stroke-width="2" stroke-dasharray="5 5"/>
<line class="acc2" x1="380" y1="160" x2="432" y2="236" stroke-width="5" stroke-linecap="round"/>
<line class="acc2" x1="520" y1="160" x2="468" y2="236" stroke-width="5" stroke-linecap="round"/>
<rect class="acc" x="420" y="250" width="60" height="12" rx="4" stroke-width="3"/><text class="t-acc" x="450" y="284" text-anchor="middle" font-size="18">x5</text>
<text x="450" y="318" text-anchor="middle" font-size="18">3 of 3 balls hit: 15</text>
</svg>
<figcaption>The same two gates with and without a funnel. Two walls in a V more than double the result here, without adding any multiplier.</figcaption>
</figure>

<h3>5. Change one thing at a time</h3>
<p>Since the physics is repeatable, treat each drop like an experiment. Move one piece, drop, compare the count. If you move three things and the number goes up, you will not know which change helped. If it goes down, you will not know which one to undo.</p>

<h2>Protect the top of the stream</h2>
<p>Lava subtracts balls, and where a ball dies matters a lot. A ball lost above a x10 gate costs you ten balls at the end. A ball lost below the last gate costs you one. So when lava sits near the top of a level, spend your walls and bumpers there first, even if it means a looser funnel lower down.</p>
<p>Bumpers need care. They kick balls away hard, which is great for throwing a stream clear of a lava pool and terrible near an edge. On <strong>Bumper</strong>, the game's own tip after a miss is to put the bumper under the middle of the falling balls so it splits them out past the lava, rather than beside the lava where it tends to kick them in.</p>

<h2>Timing the moving pieces</h2>
<p>From <strong>Mover</strong> onwards some gates slide, some walls close and open, and one x10 gate pulses between thin and wide (<strong>Shrinking gate</strong>). The motion is identical on every drop, so it is a timing puzzle, not a reflex test.</p>
<ul>
  <li>Watch one full cycle of the moving piece before you place anything.</li>
  <li>Place a fixed piece above the mover to delay or redirect the stream. A wall that adds a short detour can shift the arrival time by just enough.</li>
  <li>On <strong>Closing walls</strong> and <strong>Crusher</strong>, catch the stream below the moving walls rather than trying to thread it through at the right moment.</li>
</ul>

<h2>Notes on levels that stop people</h2>
<p>The game counts anonymous plays, and a few levels have clearly been harder than intended. These are the ones that have had extra tips added:</p>
<ul>
  <li><strong>Ramp (level 4).</strong> The first gate is easy to place in the ball's flight; the second one is the usual miss. Put it right after the first, where its three balls are flying.</li>
  <li><strong>Tap to turn (level 6).</strong> Tapping a placed gate rotates it. Turn the gate upright under the ball and use the wall to cover the lava.</li>
  <li><strong>Mirror (level 8).</strong> Tilt the wall so the ball bounces off it the way light bounces off a mirror. There is a whole <a href="/articles/angle-in-angle-out-mirror-geometry">article on that geometry</a>.</li>
  <li><strong>Lava maze (level 26).</strong> Without a wall after the ramp, every run scores zero. Tilt a wall like / just past the ramp to send the ball back left.</li>
  <li><strong>Two to the tenth (level 22).</strong> Eight x2 gates and four walls. The ceiling is 256, three stars need 150. Stack the gates in a tight column and use the walls to stop the stream widening.</li>
</ul>

<h2>When to use the hint</h2>
<p>The Hint button draws ghost outlines of one good layout, found by the solver that checked every level is beatable. It is always there if you want it. If you miss a level several times in a row (once on level 6, twice on levels 1 to 10, three times after that) the game turns the hint on for you.</p>
<p>A good way to use it without spoiling the puzzle: look at where the ghost puts the <em>first</em> piece only, then switch the hint off and finish the layout yourself. The solver's layout reaches three stars, but it is only one answer; there is often more than one way to get there.</p>

<h2>The daily challenge and the sandbox</h2>
<p>The daily challenge is a level from the game flipped left to right, with its own targets, the same for everyone until midnight UTC. Flipping is a good test of whether you understood a level or memorised it. If you know the original, mirror your old layout and then fine-tune.</p>
<p>The sandbox removes the targets and gives you unlimited gates, mega gates, walls, bumpers and pegs, up to 40 pieces. With Recycle on, balls that fall out of the bottom come back in at the top with their gate memory cleared. It is the best place to practise funnels, because you can watch the same spray loop through your design again and again.</p>

<div class="try">
  <p><strong>Try it yourself.</strong> Pick a level you have one star on, drop once with an empty board, and apply the routine above. See whether the funnel alone gets you the next star.</p>
  <a class="go" href="/bump-theory/">Play 1 Ball &rarr; 10,000</a>
  <a class="go alt" href="https://www.youtube.com/@bumptheory" rel="noopener" target="_blank">Watch Bump Theory</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/maths-of-1-ball-to-10000">The maths of 1 ball becoming 10,000</a></li>
  <li><a href="/articles/angle-in-angle-out-mirror-geometry">Angle in, angle out: the geometry of mirrors and bouncing balls</a></li>
  <li><a href="/articles/how-bump-theory-simulations-are-made">How Bump Theory simulations are made</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Level data, star targets, spray angles and hint rules are taken from the game's own code: <a href="/bump-theory/levels.js">levels.js</a>, <a href="/bump-theory/sim.js">sim.js</a> and <a href="/bump-theory/game.js">game.js</a>.</li>
</ol>
</article>
@include('site.articles._end')
@endsection
