@extends('site.layout')
@section('title', 'Why Doubling Always Surprises Us | Saagar Verma')
@section('og_title', 'Why Doubling Always Surprises Us')
@section('description', 'The chessboard and the rice, folding paper to the Moon, the lily pond riddle and the rule of 70: why our gut keeps guessing too low when things double, and simple habits that fix it.')
@section('path', '/articles/why-doubling-surprises-us')
@section('og_image', 'https://saagarverma.com/bump-theory/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">Ask people to guess where something ends up after it doubles thirty times and nearly everyone guesses far too low. This is not a lack of maths. Psychologists have measured it for fifty years and given it a name, exponential growth bias. Our intuition is built for adding, and doubling is not adding.</p>

<h2>The king, the chessboard and the rice</h2>
<p>There is an old story, told in many versions, about the inventor of chess. Offered any reward, he asks for one grain of rice on the first square of the board, two on the second, four on the third, and so on, doubling each time across all 64 squares. The king laughs at such a small request. He stops laughing when the granary runs out.</p>
<p>The first row of the board is harmless: 255 grains in total, a small handful. By the end of the second row the running total passes 65,000 grains, a large bag. Square 64 on its own needs 2<sup>63</sup> grains, about 9.2 billion billion, and the whole board needs just under twice that, about 18.4 billion billion.</p>
<p>How much is that? A grain of rice weighs roughly 25 milligrams. Multiply out and the board needs around 460 billion tonnes of rice. The whole world harvests well under a billion tonnes a year, so the king owes several hundred years of every rice field on Earth. The exact figure depends on the size of the grain, but no reasonable grain size rescues him.</p>

<h2>Fold a sheet of paper to the Moon</h2>
<p>A sheet of printer paper is about a tenth of a millimetre thick. Fold it in half and it is two sheets thick. Each fold doubles the thickness. After 7 folds it is about 1.3 centimetres, the thickness of a small notebook. After 10, about 10 centimetres.</p>
<p>Keep going in your imagination. After 20 folds the stack is about 100 metres, as tall as a church spire. After 30 it reaches about 107 kilometres, past the line where space officially begins. After 42 folds it is about 440,000 kilometres thick, further than the Moon, which is about 384,000 kilometres away on average.</p>
<p>You cannot actually do this, of course. Each fold needs more paper than the last, and in practice most people give up at around seven. In 2002 a high-school student, Britney Gallivan, worked out exactly how much paper a given number of folds needs and then folded one very long strip of paper in half twelve times. The fact that twelve is a record tells you how fast doubling eats up material.</p>

<h2>Why your gut guesses low</h2>
<p>In 1975 the Dutch psychologist Willem Wagenaar and Sabato Sagaria showed people a series of numbers growing exponentially and asked them to predict where the series would go next. Most predicted far too little. Their guesses looked as if they were continuing the recent trend in a straight line, rather than continuing the doubling. Later studies found the same pattern, including one built around the riddle below.</p>
<p>The reason seems to be that we extrapolate by adding. If something grew by 10 last week, we expect it to grow by about 10 next week. That works for most things in daily life: queues, savings jars, the hours until the weekend. It fails badly for anything that grows in proportion to its own size.</p>

<figure class="fig">
<svg viewBox="0 0 600 320" role="img" aria-labelledby="db1t"><title id="db1t">Two lines over ten steps. Adding 100 each step reaches 1,000. Doubling from 1 stays near the bottom for six steps, then shoots up to 1,024.</title>
<line class="ln" x1="60" y1="270" x2="570" y2="270" stroke-width="2"/>
<line class="ln" x1="60" y1="270" x2="60" y2="30" stroke-width="2"/>
<text x="52" y="275" text-anchor="end" font-size="15">0</text>
<text x="52" y="155" text-anchor="end" font-size="15">500</text>
<text x="52" y="40" text-anchor="end" font-size="15">1,000</text>
<line class="ln-soft" x1="60" y1="150" x2="570" y2="150" stroke-width="1"/>
<line class="ln-soft" x1="60" y1="35" x2="570" y2="35" stroke-width="1"/>
<text x="60" y="295" text-anchor="middle" font-size="15">0</text>
<text x="315" y="295" text-anchor="middle" font-size="15">5</text>
<text x="570" y="295" text-anchor="middle" font-size="15">10 steps</text>
<polyline class="acc2" points="60,270 111,246 162,222 213,198 264,174 315,150 366,126 417,102 468,78 519,54 570,30" stroke-width="3.5" stroke-linejoin="round"/>
<polyline class="acc" points="60,270 111,270 162,269 213,268 264,266 315,262 366,255 417,240 468,209 519,148 570,24" stroke-width="3.5" stroke-linejoin="round"/>
<text class="t-acc2" x="300" y="128" text-anchor="end" font-size="18">add 100 each step</text>
<text class="t-acc" x="455" y="196" text-anchor="end" font-size="18">double each step</text>
<text class="t-strong" x="560" y="20" text-anchor="end" font-size="16">1,024</text>
</svg>
<figcaption>Adding 100 a step versus doubling from 1. For six steps the doubling line looks like nothing is happening. Then it overtakes everything in three steps.</figcaption>
</figure>

<p>The chart shows the trap. For most of the run, doubling looks slower than steady adding. If you judge by the early part of the curve, you conclude it is small and stays small. The late part is where all the growth lives.</p>

<h2>The lily pond riddle</h2>
<p>A lily pad in a pond doubles in size every day. After 30 days it covers the whole pond. On which day did it cover half the pond?</p>
<p>The instinctive answer is day 15. The right answer is day 29. If it doubles every day, then the day before it covers the pond, it covers half. Two days before, a quarter. Five days before the end, it covers about 3% of the pond, and anyone looking would say there is plenty of room left.</p>
<p>Wagenaar returned to this riddle with a duckweed version in 1979 and found that people struggled with it even after hints. It captures something important: in a doubling process, the warning signs are tiny right up until the moment they are not.</p>

<h2>Each step beats everything before it</h2>
<p>Here is a fact that helps the gut more than any formula. When something doubles, each new step is bigger than all the previous steps added together. On the chessboard, square 10 holds 512 grains, while squares 1 to 9 hold 511 between them. Square 64 holds more than the other 63 squares combined.</p>
<p>So if a doubling process has been running for a while and you ask "how much more could there possibly be?", the honest answer is: at least as much again, in the next step alone.</p>

<h2>The rule of 70</h2>
<p>Real growth is rarely a neat doubling at each step. Money grows a few percent a year; a town grows by a percentage of its population. To turn a percentage into a doubling time, use the rule of 70: divide 70 by the growth rate in percent.</p>
<ul>
  <li>Growing 1% a year, something doubles in about 70 years.</li>
  <li>Growing 7% a year, it doubles in about 10 years.</li>
  <li>Growing 10% a year, about 7 years.</li>
</ul>
<p>The 70 comes from the natural logarithm of 2, which is about 0.693. The rule is an approximation that works best for small rates; at 7% the exact answer is 10.2 years, close enough for planning. Once you know the doubling time, you can count doublings instead of percentages, and counting doublings is something the gut can manage.</p>
<p>This matters for money. Economists Victor Stango and Jonathan Zinman found that households who underestimate how interest compounds tend to borrow more and save less than households who estimate it well. The bias costs real money in both directions: debts grow faster than expected and savings are undervalued.</p>

<h2>What stops doubling</h2>
<p>Nothing in the real world doubles forever. Bacteria run out of food, ponds run out of surface, and money runs into inflation and taxes. Real growth curves usually start out exponential and then bend over as a limit approaches, an S shape that biologists call logistic growth. The early part of an S curve and a pure doubling curve look almost the same, which is part of why early growth is so easy to misjudge in either direction.</p>
<p>The <a href="/articles/maths-of-1-ball-to-10000">maths of 1 ball becoming 10,000</a> shows the limit inside the game: gates only multiply the balls that actually reach them. In the sandbox, Recycle removes that limit for as long as the balls keep looping, and you can watch a single x2 gate pass a thousand in ten loops.</p>

<h2>Habits that help</h2>
<ul>
  <li><strong>Count doublings, not amounts.</strong> Ten doublings is about a thousand times; twenty is about a million; thirty, about a billion.</li>
  <li><strong>Ask about the step before the end.</strong> If the pond is full on day 30, it was half full on day 29.</li>
  <li><strong>Use a logarithmic chart.</strong> On a log scale, steady doubling is a straight line, so a change in the growth rate is easy to see.</li>
  <li><strong>Distrust "it's still small".</strong> In a doubling process, small is normal right up until the end.</li>
</ul>
<p>There is some good news here. Lammers, Crusius and Gast showed in 2020 that simply explaining exponential growth to people, with a worked example, improved their estimates. The bias is strong but not fixed.</p>

<div class="try">
  <p><strong>Try it yourself.</strong> Open the sandbox, place a single x2 gate, turn Recycle on and press DROP. Before you watch, guess the count after ten loops. Then see how far off your gut was.</p>
  <a class="go" href="/bump-theory/">Play 1 Ball &rarr; 10,000</a>
  <a class="go alt" href="https://www.youtube.com/@bumptheory" rel="noopener" target="_blank">Watch Bump Theory</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/maths-of-1-ball-to-10000">The maths of 1 ball becoming 10,000</a></li>
  <li><a href="/articles/1-ball-to-10000-strategy-guide">1 Ball to 10,000: a strategy guide for three stars</a></li>
  <li><a href="/articles/how-likely-is-a-perfect-tie">How likely is a perfect tie?</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Wagenaar, W. A. &amp; Sagaria, S. D. (1975). Misperception of exponential growth. <em>Perception &amp; Psychophysics</em> 18, 416&ndash;422. <a href="https://doi.org/10.3758/BF03204114" rel="noopener" target="_blank">doi:10.3758/BF03204114</a></li>
  <li>Wagenaar, W. A. &amp; Timmers, H. (1979). The pond-and-duckweed problem: three experiments on the misperception of exponential growth. <em>Acta Psychologica</em> 43, 239&ndash;251. <a href="https://doi.org/10.1016/0001-6918(79)90028-3" rel="noopener" target="_blank">doi:10.1016/0001-6918(79)90028-3</a></li>
  <li>Stango, V. &amp; Zinman, J. (2009). Exponential growth bias and household finance. <em>Journal of Finance</em> 64, 2807&ndash;2849. <a href="https://doi.org/10.1111/j.1540-6261.2009.01518.x" rel="noopener" target="_blank">doi:10.1111/j.1540-6261.2009.01518.x</a></li>
  <li>Lammers, J., Crusius, J. &amp; Gast, A. (2020). Correcting misperceptions of exponential coronavirus growth increases support for social distancing. <em>PNAS</em> 117, 16264&ndash;16266. <a href="https://doi.org/10.1073/pnas.2006048117" rel="noopener" target="_blank">doi:10.1073/pnas.2006048117</a></li>
  <li>Food and Agriculture Organization of the United Nations. FAOSTAT crop production data (world rice production). <a href="https://www.fao.org/faostat/en/" rel="noopener" target="_blank">fao.org/faostat</a></li>
</ol>
</article>
@include('site.articles._end')
@endsection
