@props(['task_id', 'task_name', 'task_description', 'task_issue_date', 'user_name'])
<div class="ps-task">
  <h4>{{ $task_name }}</h4>
  <p>{{ $task_description }}</p>
  <div class="ps-task-user">
    <img src="{{ asset('./img/pfp.jpg') }}" alt="">
    <p>{{ $user_name }}</p>
  </div>
  <div class="ps-task-items">
    <p>{{ $task_issue_date }}</p>
    <div class="ps-task-moves">
      <form action="" class="ps-task-move back">
        @csrf
        <button type="submit">
          <i class="fa fa-circle-arrow-left"></i>
        </button>
      </form>
      
      <form action="" class="ps-task-move forward">
        @csrf
        <button type="submit">
          <i class="fa fa-circle-arrow-right"></i>
        </button>
      </form>
    </div>
  </div>
</div>