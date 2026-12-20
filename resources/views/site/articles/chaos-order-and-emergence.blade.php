@extends('site.layout')
@section('title', 'Chaos, Order and Emergence: How Simple Rules Make Complex Patterns | Saagar Verma')
@section('og_title', 'Chaos, Order and Emergence: How Simple Rules Make Complex Patterns')
@section('description', 'What scientists mean by chaos, why it is not the same as random, how a tiny change can wreck a forecast, and how order can appear in a crowd with nobody in charge.')
@section('path', '/articles/chaos-order-and-emergence')
@section('og_image', 'https://saagarverma.com/metronomes/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">In everyday speech, chaos means a mess. In science it means something much more specific: a system that follows exact rules, with no randomness at all, yet still becomes impossible to predict. Strangely, the same kind of simple rules can also do the opposite and make a jumble settle into perfect order. This article explains both, and why they are two sides of one idea.</p>

<h2>Chaos is not the same as random</h2>
<p>Roll a die and the result is random in the everyday sense: nothing you can measure in advance tells you the answer. A chaotic system is different. Every step follows from the one before by a fixed rule. If you knew the starting state <em>exactly</em> and did the sums exactly, you would get the same future every time. Scientists call this <em>deterministic</em>.</p>
<p>The catch is the word "exactly". In a chaotic system, any tiny difference in the starting state grows quickly, roughly doubling again and again, until the two futures have nothing to do with each other. Since no real measurement is perfect, long-range prediction is hopeless even though nothing random is going on. This property is called <em>sensitive dependence on initial conditions</em>, and it is the heart of chaos.</p>

<h2>Lorenz and the rounded number</h2>
<p>The classic story comes from the meteorologist Edward Lorenz at MIT. In the early 1960s he was running a small weather model on a computer. Wanting to look at one run again, he restarted it from the middle, typing in numbers from a printout. The printout showed three decimal places while the computer kept six. The new run tracked the old one for a while and then wandered off into completely different weather.</p>
<p>Lorenz realised this was not a fault in the machine. His equations simply magnified that rounding error of less than one part in a thousand. In 1963 he published a stripped-down model of three equations, now called the Lorenz system, that shows the same behaviour. Years later he gave a talk asking whether the flap of a butterfly's wings in Brazil could set off a tornado in Texas, which is where the phrase "butterfly effect" comes from.</p>
<p>This is the real reason weather forecasts get vague after a week or two. Better computers help, but they cannot remove the effect, because the uncertainty starts in the measurements themselves.</p>

<h2>The simplest chaos you can do on a calculator</h2>
<p>You do not need a weather model to see chaos. In 1976 the biologist Robert May pointed out that a one-line rule used for animal populations already does it. Take a number x between 0 and 1, then repeat:</p>
<p class="eq">x<sub>next</sub> = r &times; x &times; (1 &minus; x)</p>
<p>With r below 3, x settles to one steady value. Push r a little above 3 and it flips between two values, then four, then eight. Beyond about 3.57 the pattern stops repeating altogether. At r = 4 it is fully chaotic. The figure shows two runs at r = 4 that start at 0.2 and 0.2001. For about seven steps you cannot tell them apart. By step 12 one is near the top while the other is in the middle, and from then on they share nothing.</p>

<figure class="fig">
<svg viewBox="0 0 600 290" role="img" aria-labelledby="c1t"><title id="c1t">Two runs of the logistic map with r = 4, starting at 0.2 and 0.2001. They match for about seven steps, then split apart completely.</title>
<line class="ln-soft" x1="60" y1="230" x2="560" y2="230" stroke-width="1.5"/>
<line class="ln-soft" x1="60" y1="50" x2="560" y2="50" stroke-width="1.5"/>
<line class="ln-soft" x1="60" y1="50" x2="60" y2="230" stroke-width="1.5"/>
<text x="52" y="235" text-anchor="end" font-size="16">0</text>
<text x="52" y="55" text-anchor="end" font-size="16">1</text>
<polyline class="acc" stroke-width="2.5" stroke-linejoin="round" points="60.0,194.0 72.5,114.8 85.0,64.1 97.5,178.0 110.0,82.1 122.5,124.6 135.0,55.3 147.5,209.6 160.0,157.6 172.5,56.9 185.0,203.4 197.5,139.3 210.0,50.0 222.5,230.0 235.0,229.8 247.5,229.3 260.0,227.2 272.5,218.9 285.0,188.3 297.5,101.8 310.0,82.4 322.5,123.7 335.0,55.9 347.5,207.3 360.0,150.5 372.5,52.5 385.0,220.3 397.5,193.4 410.0,113.3 422.5,65.8 435.0,172.3 447.5,73.2 460.0,149.0 472.5,51.8 485.0,222.8 497.5,202.4 510.0,136.4 522.5,50.3 535.0,228.9 547.5,225.5 560.0,212.4"/>
<polyline class="acc2" stroke-width="2.5" stroke-linejoin="round" stroke-dasharray="7 4" points="60.0,194.0 72.5,114.8 85.0,64.2 97.5,177.8 110.0,81.8 122.5,125.3 135.0,54.8 147.5,211.4 160.0,163.3 172.5,62.0 185.0,185.1 197.5,95.3 210.0,94.4 222.5,96.2 235.0,92.7 247.5,99.8 260.0,85.9 272.5,115.1 285.0,63.8 297.5,179.1 310.0,83.9 322.5,119.9 335.0,59.0 347.5,195.8 360.0,119.3 372.5,59.5 385.0,193.9 397.5,114.5 410.0,64.5 422.5,176.8 435.0,80.1 447.5,129.7 460.0,52.4 472.5,220.7 485.0,194.5 497.5,116.1 510.0,62.7 522.5,182.8 535.0,90.8 547.5,103.8 560.0,79.1"/>
<text class="t-acc" x="60" y="30" font-size="19">start 0.2</text>
<text class="t-acc2" x="200" y="30" font-size="19">start 0.2001</text>
<text x="310" y="272" text-anchor="middle" font-size="18">step 0 to 40</text>
</svg>
<figcaption>Same rule, starting values 0.0001 apart. The gap roughly doubles each step until, around step 10, the two runs are unrelated.</figcaption>
</figure>

<h2>The double pendulum: chaos you can hold</h2>
<p>Hang a second pendulum from the end of the first and let it go from high up. The lower arm whips and flips over the top in ways that never seem to repeat. Release it twice from what looks like the same position and the two swings agree for a second or two, then part company. In 1992 a team including James Yorke, one of the people who gave "chaos" its scientific name, measured this on a real double pendulum and confirmed that small differences in starting angle grow exponentially.</p>
<p>Notice that a single pendulum is not chaotic. Neither is a metronome. Chaos needs at least three interacting variables in a continuous system like this, and the double pendulum just about has enough freedom to qualify.</p>

<h2>Emergence: order with nobody in charge</h2>
<p>Now the other half. <em>Emergence</em> is the name for patterns that appear in a group but are not written into any single member. No starling decides the shape of a murmuration. No metronome decides the beat. Each part follows local rules, reacting only to what is near it, and a large-scale pattern turns up anyway.</p>
<p>The physicist Philip Anderson made a famous case for taking this seriously in a 1972 essay called "More is different". His point was that knowing the rules for single particles does not, in practice, tell you what huge numbers of them will do together. New behaviour shows up at each level of scale and needs its own explanations.</p>
<p>Familiar examples include:</p>
<ul>
  <li><strong>Synchronisation.</strong> Metronomes on a rolling board, fireflies flashing together, an audience slipping into unison applause. Each member only feels a weak pull from the others.</li>
  <li><strong>Flocks and schools.</strong> Birds and fish follow a few simple rules about spacing and direction, and the group moves like one animal.</li>
  <li><strong>Traffic jams.</strong> A jam can drift backwards along a motorway even though every car in it is moving forwards.</li>
  <li><strong>Crystals and snowflakes.</strong> Water molecules attach by local rules, and six-fold symmetry appears across the whole flake.</li>
</ul>

<h2>How chaos and order fit together</h2>
<p>It can seem odd that simple rules produce unpredictable chaos in one case and neat order in another. The difference lies in what happens to small differences.</p>
<p>In a chaotic system, small differences grow. Two nearly identical starts drift apart, and the system never settles. In a synchronising system, small differences shrink. If one metronome runs a little ahead, the motion of the board holds it back; if it lags, the board helps it along. Errors get corrected instead of amplified, so the group falls into one shared rhythm. The full mechanism is in our article on <a href="/articles/why-metronomes-sync">why metronomes sync on a moving board</a>.</p>
<p>Many real systems have both tendencies at once, and which wins can depend on a single setting. In the logistic map, that setting is r. On a board of metronomes, it is how freely the board can move compared with how different the metronomes' natural tempos are. Make the board heavy and the order fades; make it light and order wins. This is why the Chaos to Order channel can take the same set of metronomes and show both outcomes just by changing the conditions.</p>

<h2>Why it matters outside the lab</h2>
<p>Chaos sets honest limits. It tells us why a ten-day weather forecast is a sketch, why a game of snooker is hard to plan more than a few collisions ahead, and why a simulation run on two different computers can drift apart if their rounding differs. Programmers who make physics simulations run into this all the time: the only way to get the same result twice is to make every calculation happen in exactly the same order with the same numbers.</p>
<p>Emergence is the hopeful half. It shows that large, organised behaviour does not always need a planner. A few local rules, repeated many times, can be enough.</p>

<div class="try">
  <p><strong>Try it yourself.</strong> In the Metronome Sync Game, start 100 metronomes at random and watch order appear with nobody in charge. Then press Add weights to make the board heavy and see the order stall.</p>
  <a class="go" href="/metronomes/">Play the Metronome Sync Game</a>
  <a class="go alt" href="https://www.youtube.com/@chaostoorderlab" rel="noopener" target="_blank">Watch Chaos to Order</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/why-metronomes-sync">Why do metronomes sync on a moving board?</a></li>
  <li><a href="/articles/how-flocks-are-simulated">How flocks and crowds are simulated</a></li>
  <li><a href="/articles/euler-verlet-and-rk4">Euler, Verlet and RK4: how simulations move time forward</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Lorenz, E. N. (1963). Deterministic nonperiodic flow. <em>Journal of the Atmospheric Sciences</em> 20, 130&ndash;141. <a href="https://doi.org/10.1175/1520-0469(1963)020%3C0130:DNF%3E2.0.CO;2" rel="noopener" target="_blank">doi:10.1175/1520-0469(1963)020&lt;0130:DNF&gt;2.0.CO;2</a></li>
  <li>May, R. M. (1976). Simple mathematical models with very complicated dynamics. <em>Nature</em> 261, 459&ndash;467. <a href="https://doi.org/10.1038/261459a0" rel="noopener" target="_blank">doi:10.1038/261459a0</a></li>
  <li>Shinbrot, T., Grebogi, C., Wisdom, J. &amp; Yorke, J. A. (1992). Chaos in a double pendulum. <em>American Journal of Physics</em> 60, 491&ndash;499. <a href="https://doi.org/10.1119/1.16860" rel="noopener" target="_blank">doi:10.1119/1.16860</a></li>
  <li>Anderson, P. W. (1972). More is different. <em>Science</em> 177, 393&ndash;396. <a href="https://doi.org/10.1126/science.177.4047.393" rel="noopener" target="_blank">doi:10.1126/science.177.4047.393</a></li>
</ol>
</article>
@include('site.articles._end')
@endsection
