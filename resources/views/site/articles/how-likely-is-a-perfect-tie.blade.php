@extends('site.layout')
@section('title', 'How Likely Is a Perfect Tie? | Saagar Verma')
@section('og_title', 'How Likely Is a Perfect Tie?')
@section('description', 'Flip 100 fair coins and an exact 50-50 split happens only about 8% of the time. The maths of ties, long streaks, one-sided races and the 50 vs 50 challenge in the Metronome Sync Game.')
@section('path', '/articles/how-likely-is-a-perfect-tie')
@section('og_image', 'https://saagarverma.com/metronomes/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">Flip a fair coin 100 times. The single most likely result is exactly 50 heads and 50 tails, yet it happens only about 8 times in 100. The more you flip, the closer the split gets to half and half in percentage terms, and the less likely a perfect tie becomes. Both facts are true at once, and they explain a lot about streaks, close races and why a perfectly balanced crowd of metronomes is so rare.</p>

<h2>The most likely result is still unlikely</h2>
<p>With two coins there are four equally likely outcomes: HH, HT, TH and TT. Two of them are a tie, so the chance of a 1-1 split is 2 in 4, or 50%. With four coins there are 16 outcomes, and 6 of them have exactly two heads, so a 2-2 tie has a chance of 6 in 16, or 37.5%.</p>
<p>The pattern continues. To count the ways of getting exactly k heads in n flips, mathematicians use the <em>binomial coefficient</em>, written C(n, k) and read "n choose k". Every sequence of flips is equally likely, so the chance of exactly k heads is that count divided by the total number of sequences, 2<sup>n</sup>:</p>
<p class="eq">P(exactly k heads in n flips) = C(n, k) / 2<sup>n</sup></p>
<p>For 100 flips and k = 50, that works out to 0.0796, just under 8%. No other single number of heads is as likely as 50, but there are so many near-misses (49, 51, 48, 52 and so on) that together they swamp it.</p>

<figure class="fig">
<svg viewBox="0 0 600 300" role="img" aria-labelledby="t1t"><title id="t1t">Bar chart of the chance of each number of heads from 30 to 70 in 100 fair coin flips. The bar at 50 is the tallest, at about 8 percent, and the bars fall away smoothly on both sides.</title>
<line class="ln-soft" x1="58" y1="230" x2="546" y2="230" stroke-width="2"/>
<rect class="f-dim" x="61.0" y="229.9" width="9.7" height="0.1"/>
<rect class="f-dim" x="72.7" y="229.9" width="9.7" height="0.1"/>
<rect class="f-dim" x="84.4" y="229.7" width="9.7" height="0.3"/>
<rect class="f-dim" x="96.1" y="229.5" width="9.7" height="0.5"/>
<rect class="f-dim" x="107.8" y="229.0" width="9.7" height="1.0"/>
<rect class="f-dim" x="119.5" y="228.0" width="9.7" height="2.0"/>
<rect class="f-dim" x="131.2" y="226.5" width="9.7" height="3.5"/>
<rect class="f-dim" x="143.0" y="223.9" width="9.7" height="6.1"/>
<rect class="f-dim" x="154.7" y="219.9" width="9.7" height="10.1"/>
<rect class="f-dim" x="166.4" y="213.9" width="9.7" height="16.1"/>
<rect class="f-dim" x="178.1" y="205.5" width="9.7" height="24.5"/>
<rect class="f-dim" x="189.8" y="194.1" width="9.7" height="35.9"/>
<rect class="f-dim" x="201.5" y="179.6" width="9.7" height="50.4"/>
<rect class="f-dim" x="213.2" y="162.0" width="9.7" height="68.0"/>
<rect class="f-dim" x="224.9" y="141.9" width="9.7" height="88.1"/>
<rect class="f-dim" x="236.6" y="120.4" width="9.7" height="109.6"/>
<rect class="f-dim" x="248.3" y="98.9" width="9.7" height="131.1"/>
<rect class="f-dim" x="260.0" y="79.4" width="9.7" height="150.6"/>
<rect class="f-dim" x="271.7" y="63.7" width="9.7" height="166.3"/>
<rect class="f-dim" x="283.4" y="53.5" width="9.7" height="176.5"/>
<rect class="f-acc" x="295.1" y="50.0" width="9.7" height="180.0"/>
<rect class="f-dim" x="306.9" y="53.5" width="9.7" height="176.5"/>
<rect class="f-dim" x="318.6" y="63.7" width="9.7" height="166.3"/>
<rect class="f-dim" x="330.3" y="79.4" width="9.7" height="150.6"/>
<rect class="f-dim" x="342.0" y="98.9" width="9.7" height="131.1"/>
<rect class="f-dim" x="353.7" y="120.4" width="9.7" height="109.6"/>
<rect class="f-dim" x="365.4" y="141.9" width="9.7" height="88.1"/>
<rect class="f-dim" x="377.1" y="162.0" width="9.7" height="68.0"/>
<rect class="f-dim" x="388.8" y="179.6" width="9.7" height="50.4"/>
<rect class="f-dim" x="400.5" y="194.1" width="9.7" height="35.9"/>
<rect class="f-dim" x="412.2" y="205.5" width="9.7" height="24.5"/>
<rect class="f-dim" x="423.9" y="213.9" width="9.7" height="16.1"/>
<rect class="f-dim" x="435.6" y="219.9" width="9.7" height="10.1"/>
<rect class="f-dim" x="447.3" y="223.9" width="9.7" height="6.1"/>
<rect class="f-dim" x="459.0" y="226.5" width="9.7" height="3.5"/>
<rect class="f-dim" x="470.8" y="228.0" width="9.7" height="2.0"/>
<rect class="f-dim" x="482.5" y="229.0" width="9.7" height="1.0"/>
<rect class="f-dim" x="494.2" y="229.5" width="9.7" height="0.5"/>
<rect class="f-dim" x="505.9" y="229.7" width="9.7" height="0.3"/>
<rect class="f-dim" x="517.6" y="229.9" width="9.7" height="0.1"/>
<rect class="f-dim" x="529.3" y="229.9" width="9.7" height="0.1"/>
<text x="65.9" y="256" text-anchor="middle" font-size="18">30</text>
<text x="182.9" y="256" text-anchor="middle" font-size="18">40</text>
<text class="t-acc" x="300" y="256" text-anchor="middle" font-size="18">50</text>
<text x="417.1" y="256" text-anchor="middle" font-size="18">60</text>
<text x="534.1" y="256" text-anchor="middle" font-size="18">70</text>
<text x="300" y="286" text-anchor="middle" font-size="19">number of heads in 100 flips</text>
<text class="t-acc" x="318" y="40" font-size="21">exactly 50: 7.96%</text>
</svg>
<figcaption>The chance of each number of heads in 100 fair flips. The exact tie at 50 is the tallest bar, but it is still only about 1 in 12.6. Everything from 45 to 55 together covers about 73%.</figcaption>
</figure>

<h2>More flips, closer to half, fewer exact ties</h2>
<p>Here is how the chance of a perfect tie shrinks as the number of flips grows. All of these are exact values, worked out from the formula above.</p>
<div class="tbl"><table>
<tr><th>Flips</th><th class="n">Chance of an exact tie</th></tr>
<tr><td>2</td><td class="n">50%</td></tr>
<tr><td>10</td><td class="n">24.6%</td></tr>
<tr><td>100</td><td class="n">7.96%</td></tr>
<tr><td>1,000</td><td class="n">2.52%</td></tr>
<tr><td>10,000</td><td class="n">0.80%</td></tr>
</table></div>
<p>There is a neat shortcut for large numbers of flips. The chance of an exact tie in n flips is close to the square root of 2 divided by (&pi; &times; n):</p>
<p class="eq">P(exact tie) &asymp; &radic;(2 / (&pi; n))</p>
<p>For 100 flips this gives 0.0798, very close to the true 0.0796. The square root is the important part. Multiply the number of flips by 100 and a tie becomes only 10 times less likely, not 100 times.</p>
<p>So why does the share of heads still settle near 50%? Because the typical gap between heads and tails grows only with the square root of the number of flips too. After 100 flips, a gap of around 10 is normal. After 10,000 flips, a gap of around 100 is normal. As a raw count the gap gets bigger, but as a percentage of all the flips it gets smaller: 10 out of 100 is 10%, while 100 out of 10,000 is 1%. This is the law of large numbers at work. It promises that the <em>proportion</em> settles down, never that the counts end up exactly level.</p>
<p>For 100 flips, the chance of landing anywhere from 45 to 55 heads is about 73%, and anywhere from 40 to 60 is about 96%. Close is very likely. Exact is not.</p>

<h2>Streaks are longer than people expect</h2>
<p>Ask someone to write down a "random" list of 100 heads and tails and they will usually avoid long runs, because long runs feel suspicious. Real coins do not care. Working the numbers through for 100 fair flips:</p>
<ul>
  <li>The chance of seeing a run of at least 6 in a row of the same side is about 81%.</li>
  <li>The chance of a run of at least 7 is about 54%, so it is more likely than not.</li>
  <li>On average, the longest run in 100 flips is about 7 long.</li>
</ul>
<p>The mathematician Mark Schilling wrote a well-known paper on exactly this question, and the rough rule he gives is that the longest run in n flips is usually close to log<sub>2</sub>(n). For 100 flips, log<sub>2</sub>(100) is about 6.6. If a list of 100 "coin flips" has no run longer than 4, it was probably made up by a person.</p>
<p>Streaks and ties are two sides of the same idea. Randomness is lumpy. It does not take turns politely, so it rarely lands exactly level and often wanders off to one side for a while.</p>

<h2>Who leads in a long, fair race?</h2>
<p>Imagine two players who each win a point on a coin flip, 100 times. You might expect the lead to swap back and forth constantly, with each player ahead about half the time. The opposite is true. The most likely outcome is that one player is ahead for almost the whole game.</p>
<p>This is called the <em>arcsine law</em>, and it is one of the most surprising results in probability. For 100 flips, the chance that one player leads for at least 90% of the game is about 44%. The chance that they share the lead almost exactly evenly, close to 50 flips each, is under 4%.</p>
<p>There is an even stranger fact hiding here. The chance that the score is <em>never</em> level again after the start, in all 100 flips, is exactly the same as the chance of a 50-50 tie at the end: about 7.96%. That is not a coincidence. It falls out of a counting argument called the reflection principle, and you can find it in William Feller's classic probability textbook.</p>
<p>In sport, this is why a long run of losses does not prove a team is worse, and why a commentator's "momentum" can be nothing more than the ordinary lumpiness of chance.</p>

<h2>Ties in real races</h2>
<p>In a running race, time is continuous, so two runners crossing the line at exactly the same instant should, in theory, never happen. Ties still happen because we measure time in steps. Photo-finish systems record hundredths or thousandths of a second, and anything closer than one step looks identical. A tie is really a statement about the measuring tool, not about the runners.</p>
<p>The same idea shows up in coin flips themselves. A real coin is a physical object, and in 2007 Persi Diaconis, Susan Holmes and Richard Montgomery showed that a flipped coin should land on the side it started on slightly more often than half the time, because it wobbles as it spins. In 2023 a team led by Franti&scaron;ek Barto&scaron; tested this with 350,757 flips and found same-side landings 50.8% of the time. Heads and tails overall still came up 50-50. Physics hides tiny biases that only show up when you count enormous numbers.</p>

<h2>The 50 vs 50 tie in the Metronome Sync Game</h2>
<p>All of this leads to a challenge in our <a href="/metronomes/">Metronome Sync Game</a>. In <em>50 vs 50</em>, two teams of metronomes start perfectly in step with their own team but half a swing apart from the other team. Each team pushes the shared board one way while the other pushes it the opposite way, so the pushes cancel and the IN STEP number sits near 0%.</p>
<p>That set-up is a deliberate, perfect tie, and like a coin balanced on its edge, it cannot last. The tiniest imbalance in the pushes moves the board a little, the board's motion pulls both teams toward one side, and the imbalance grows. Left alone, the tie breaks on its own in about 15 seconds.</p>
<p>Compare that with a random start. If each of 100 metronomes picked one of two sides by a coin flip, an exact 50-50 split would happen only about 8% of the time, the same number as the coins. Most random starts are lopsided from the very beginning, and the bigger side wins quickly. A perfect tie needs to be built on purpose, which is exactly why it makes a good puzzle.</p>
<div class="note">
  <p><strong>Try a quick experiment.</strong> Flip a coin 20 times and write down the results. The chance of an exact 10-10 split is about 17.6%, so most people will not get one. Then look for your longest run. A run of 4 or more is very likely.</p>
</div>

<div class="try">
  <p><strong>Try it yourself.</strong> Set up the 50 vs 50 tie in the Metronome Sync Game and watch how long the balance survives, or press Nudge to break it early.</p>
  <a class="go" href="/metronomes/">Play the Metronome Sync Game</a>
  <a class="go alt" href="/articles/why-metronomes-sync">Why metronomes sync</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/why-metronomes-sync">Why do metronomes sync on a moving board?</a></li>
  <li><a href="/articles/why-doubling-surprises-us">Why doubling always surprises us</a></li>
  <li><a href="/articles/chaos-order-and-emergence">Chaos, order and emergence</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Feller, W. (1968). <em>An Introduction to Probability Theory and Its Applications</em>, Vol. 1, 3rd edition, chapter III (fluctuations in coin tossing and the arcsine law). Wiley.</li>
  <li>Schilling, M. F. (1990). The longest run of heads. <em>The College Mathematics Journal</em> 21(3), 196&ndash;207. <a href="https://doi.org/10.1080/07468342.1990.11973306" rel="noopener" target="_blank">doi:10.1080/07468342.1990.11973306</a></li>
  <li>Diaconis, P., Holmes, S. &amp; Montgomery, R. (2007). Dynamical bias in the coin toss. <em>SIAM Review</em> 49(2), 211&ndash;235. <a href="https://doi.org/10.1137/S0036144504446436" rel="noopener" target="_blank">doi:10.1137/S0036144504446436</a></li>
  <li>Barto&scaron;, F. et al. (2023). Fair coins tend to land on the same side they started: evidence from 350,757 flips. <a href="https://arxiv.org/abs/2310.04153" rel="noopener" target="_blank">arXiv:2310.04153</a></li>
  <li>All other numbers in this article were calculated exactly from the binomial formula C(n, k) / 2<sup>n</sup>.</li>
</ol>
</article>
@include('site.articles._end')
@endsection
