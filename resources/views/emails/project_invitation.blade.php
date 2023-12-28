<p>Hi {{ $workerName }},</p>
<p>John sent a new work for you. Please click the link below to join the new project:</p>
<p>Your Work Code: {{ $workCode }}</p>
<a href="{{ url('/join-project') }}">Join the work</a>
<p>How to join:</p>
<ol>
    <li>Go to the taskility login page.</li>
    <li>Click on "Workers Login".</li>
    <li>Enter your email and your work pin.</li>
    <li>Click on "Join the project".</li>
</ol>
<p>Good luck with the work!</p>
