@if($ocjena >= 5)
    <span class="badge bg-success">Odličan (5)</span>
@elseif($ocjena >= 4)
    <span class="badge bg-primary">Vrlo dobar (4)</span>
@elseif($ocjena >= 3)
    <span class="badge bg-warning">Dobar (3)</span>
@elseif($ocjena >= 2)
    <span class="badge bg-danger">Dovoljan (2)</span>
@else
    <span class="badge bg-secondary">Nedovoljan (1)</span>
@endif