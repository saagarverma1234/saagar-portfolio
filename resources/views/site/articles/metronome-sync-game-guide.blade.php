@extends('site.layout')
@section('title', 'How to Beat Every Challenge in the Metronome Sync Game | Saagar Verma')
@section('og_title', 'How to Beat Every Challenge in the Metronome Sync Game')
@section('description', 'A practical guide to the Metronome Sync Game: what Nudge, Shake, Flip, Add big one, Add weights and Lift 20 off really do to the board, and a plan for every challenge and the daily puzzle.')
@section('path', '/articles/metronome-sync-game-guide')
@section('og_image', 'https://saagarverma.com/metronomes/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">The Metronome Sync Game puts up to 100 metronomes on one board that can roll. Left alone, a random start usually locks into step in well under half a minute. The challenges are built to stop that from happening, and each one has a tool that unlocks it. This guide explains what every button does to the physics and how to use it.</p>

<p>If you want the theory first, read <a href="/articles/why-metronomes-sync">why metronomes sync on a moving board</a>. Here we stay practical. The timings quoted below come from running the game's own engine with no player input, so your times will vary a little with the random start.</p>

<h2>Read the screen before you touch anything</h2>
<p>The big number at the top is <strong>IN STEP</strong>. Think of every metronome as an arrow pointing to where it is in its swing; IN STEP is the length of the average arrow. 0% means the arrows cancel out, 100% means they all point the same way. The round counts as synced when the number reaches 100% and holds there for half a second, and the timer shows how long that took.</p>
<p>Two things trip people up:</p>
<ul>
  <li><strong>A low number does not always mean chaos.</strong> Two perfect teams half a swing apart read close to 0%, because their arrows point in opposite directions. Three teams a third of a swing apart cancel the same way.</li>
  <li><strong>The timer restarts when you act.</strong> It counts from the start of the round or your last action, so a late nudge costs you time on the clock as well as helping.</li>
</ul>

<h2>What each tool really does</h2>
<p>Every tool works by changing one of two things: how strongly the board links the metronomes, or how balanced their pushes on the board are.</p>
<div class="tbl"><table>
<tr><th>Button</th><th>What happens physically</th><th>Use it when</th></tr>
<tr><td>Nudge</td><td>One short shove of the board. Everyone is jolted at once.</td><td>A pattern is stuck and perfectly balanced.</td></tr>
<tr><td>Shake</td><td>A motor rocks the board at 1.1 times the dial tempo (229 against 208).</td><td>You want a fast, forced sync and do not mind whose beat wins.</td></tr>
<tr><td>Flip</td><td>Reverses chosen metronomes as they pass the centre, jumping them half a swing.</td><td>Teams cancel each other out.</td></tr>
<tr><td>Add big one</td><td>Sets down one metronome 18 times heavier than the rest.</td><td>You want a leader the crowd will follow.</td></tr>
<tr><td>Add / Remove weights</td><td>Puts 48 kg on the board, or takes it off.</td><td>Weights on: never, unless you want to see sync fail. Off: always.</td></tr>
<tr><td>Lift 20 off</td><td>Takes 20 metronomes off the board; press again to put them back.</td><td>A three-way tie needs one team made smaller.</td></tr>
</table></div>
<p>You can tap any single metronome to flip just that one. The Flip button flips several at once (choose how many with the minus and plus buttons, up to 20), and in team challenges it only picks from one team. That detail matters: flipping evenly across all teams changes nothing, because the balance stays the same.</p>
<p>On a computer the keys are N, S, F, B, W and L for the six tools, R to restart and M for sound.</p>

<figure class="fig">
<svg viewBox="0 0 600 260" role="img" aria-labelledby="g1t"><title id="g1t">Three teams of arrows at 120 degrees cancel to nothing. Flip a few from one team and a net arrow appears.</title>
<circle class="ln-soft" cx="150" cy="115" r="78" stroke-width="2"/>
<line class="ln" x1="150" y1="115" x2="228" y2="115" stroke-width="3" stroke-linecap="round"/>
<line class="ln" x1="150" y1="115" x2="111" y2="47.5" stroke-width="3" stroke-linecap="round"/>
<line class="ln" x1="150" y1="115" x2="111" y2="182.5" stroke-width="3" stroke-linecap="round"/>
<circle class="f-acc" cx="150" cy="115" r="6"/>
<text class="t-strong" x="150" y="226" text-anchor="middle" font-size="22">3 equal teams: 0%</text>
<text x="150" y="252" text-anchor="middle" font-size="18">pushes cancel, board still</text>
<circle class="ln-soft" cx="450" cy="115" r="78" stroke-width="2"/>
<line class="ln" x1="450" y1="115" x2="528" y2="115" stroke-width="3" stroke-linecap="round"/>
<line class="ln" x1="450" y1="115" x2="417" y2="58" stroke-width="2" stroke-linecap="round"/>
<line class="ln" x1="450" y1="115" x2="411" y2="182.5" stroke-width="3" stroke-linecap="round"/>
<line class="acc2" x1="450" y1="115" x2="489" y2="182.5" stroke-width="2" stroke-linecap="round"/>
<line class="acc" x1="450" y1="115" x2="462" y2="140" stroke-width="5" stroke-linecap="round"/>
<circle class="f-acc" cx="450" cy="115" r="4"/>
<text class="t-strong" x="450" y="226" text-anchor="middle" font-size="22">A few flipped: imbalance</text>
<text x="450" y="252" text-anchor="middle" font-size="18">board moves, sync begins</text>
</svg>
<figcaption>Left: three equal teams a third of a swing apart. Their arrows add to zero, so the board has nothing to work with. Right: flip a few from one team (blue arrow, now pointing the other way) and the average is no longer zero. The board starts to rock and the coupling takes over.</figcaption>
</figure>

<h2>Can 100 sync?</h2>
<p>A random start with nothing in the way. In our test runs it synced on its own in roughly 8 to 16 seconds. You can simply wait, and for a first play you should, because watching the gold bar fill is the point of the game.</p>
<p>To go faster, press <strong>Shake</strong> at the start. In the same tests the motor forced 100% in about 3.5 seconds. The cost is that the metronomes end up on the motor's beat, not their own, which is fine for this challenge because it only asks for sync.</p>

<h2>50 vs 50</h2>
<p>Pink and cyan, each team perfectly together, half a swing apart. The challenge text tells you the honest truth: left alone it breaks in about 15 seconds, because a two-way tie is unstable and any tiny imbalance grows. Your job is to beat that.</p>
<ul>
  <li><strong>Nudge once, straight away.</strong> In our runs a single nudge at the start synced the board in about 4 seconds, the quickest method we found.</li>
  <li><strong>Or flip four cyan ones.</strong> This took about 6 seconds in testing. Flipping makes one team bigger than the other, so the board starts rocking in time with the winner.</li>
</ul>
<p>Do not mash buttons. Every extra action restarts the timer.</p>

<h2>Break the 3-way tie</h2>
<p>This one never breaks on its own: three equal teams pull the board in three directions that cancel exactly, like three people pulling a ring at 120 degrees. The score is the number of flips, so fewer is better.</p>
<p>Flip from <em>one</em> team only. In test runs, flipping four was not enough to break the tie within a minute, five broke it after 15 to 25 seconds, and eight broke it in about 9 seconds. So the sweet spot for a low score is five or six flips and a bit of patience. If your first try does not tip it after half a minute, add one more flip rather than starting again.</p>

<h2>Shake at 229</h2>
<p>All metronomes are dialled to 208, and the motor shakes the board at 229. The question on screen is whose beat they end up on. Turn the motor on, watch <strong>BEAT NOW</strong> under the counter, and you will see the crowd lock to the motor at about 229. That is called entrainment: a steady outside drive that is strong enough, and close enough in tempo, drags the oscillators onto its own rhythm.</p>
<p>Switch the motor off afterwards and the crowd stays in step but settles to a beat of its own, a little above the 208 on the dial. That small rise is real physics: metronomes swinging together on a free board run slightly fast. The article on <a href="/articles/resonance-small-pushes">resonance and small pushes</a> explains why a nearby tempo can take over.</p>

<h2>Weights off</h2>
<p>48 kg of iron on the board makes it too heavy for the metronomes to move, so the link between them almost disappears. In testing, half of the runs were still short of 100% after a whole minute.</p>
<p>The fix is a single press: <strong>Remove weights</strong>. With the weights off one second in, the test board synced in under 10 seconds. If you are stuck, the game shows a hint after 12 seconds pointing you at that button.</p>

<h2>Lift 20 off</h2>
<p>Another perfect three-way tie. Press <strong>Lift 20 off</strong> and the game takes 20 of the lime team off the board. The two other teams now outweigh the third, the board starts to move, and in test runs the remaining 80 synced about 7.5 seconds later. Do nothing else while you wait; another action restarts the clock.</p>

<h2>Add 1 big one</h2>
<p>A third three-way tie, broken a different way. The big metronome pushes the board 18 times harder than any small one, so the board starts rocking to its rhythm and everyone falls in behind it. Press <strong>Add big one</strong> once and wait: test runs synced in about 8 seconds. The big one does not count towards IN STEP; it is the leader, not part of the crowd.</p>

<h2>The daily puzzle</h2>
<p>Every day at midnight UTC there is one new daily, the same for everyone, with a par time. It is always one of five kinds:</p>
<ul>
  <li><strong>Race the clock</strong>: only Nudge and Flip, with a flip limit. Nudge early, then flip only if the counter stalls.</li>
  <li><strong>Motor only</strong>: the motor is your only tool. Switch it on at the start; switching it on late wastes the clock.</li>
  <li><strong>Break the tie</strong>: a 50 vs 50 with two to four flips. Spend them all on one colour at once.</li>
  <li><strong>3-way deadlock</strong>: flips, Lift 20 off or the big one. Lift or the big one is usually quicker than flips.</li>
  <li><strong>Heavy board</strong>: start with the weights on. Remove them first, then nudge.</li>
</ul>
<p>Beat dailies on back-to-back days to build a streak. You can also make your own level with <strong>Create level</strong> and send it as a link with a target time.</p>

<div class="try">
  <p><strong>Try it yourself.</strong> Pick a challenge from the list under the board, read the goal, then try the method above. Then try it the slow way and compare.</p>
  <a class="go" href="/metronomes/">Play the Metronome Sync Game</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/why-metronomes-sync">Why do metronomes sync on a moving board?</a></li>
  <li><a href="/articles/resonance-small-pushes">Resonance: how small pushes at the right time add up</a></li>
  <li><a href="/articles/how-likely-is-a-perfect-tie">How likely is a perfect tie?</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Pantaleone, J. (2002). Synchronization of metronomes. <em>American Journal of Physics</em> 70, 992&ndash;1000. <a href="https://doi.org/10.1119/1.1501118" rel="noopener" target="_blank">doi:10.1119/1.1501118</a> (the model the game's engine solves).</li>
  <li>Strogatz, S. H. (2000). From Kuramoto to Crawford: exploring the onset of synchronization in populations of coupled oscillators. <em>Physica D</em> 143, 1&ndash;20. <a href="https://doi.org/10.1016/S0167-2789(00)00094-4" rel="noopener" target="_blank">doi:10.1016/S0167-2789(00)00094-4</a></li>
  <li>Timings in this guide: the game's own engine (public/metronomes/engine.js), run without a player for five random seeds per challenge.</li>
</ol>
</article>
@include('site.articles._end')
@endsection
