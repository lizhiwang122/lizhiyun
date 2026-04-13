<?php
date_default_timezone_set('Asia/Shanghai');
$data_file = 'data.json';

$init_data = array(
    "gardens" => array(
        "黄秋和园" => array(
            "list" => array(
                array("date"=>"2026-04-02","paid"=>98888,"fert"=>0,"pest"=>0,"lab"=>0,"note"=>"","cost"=>98888),
                array("date"=>"2026-04-06","paid"=>0,"fert"=>1320,"pest"=>0,"lab"=>0,"note"=>"","cost"=>1320),
                array("date"=>"2026-04-07","paid"=>0,"fert"=>3410,"pest"=>976,"lab"=>400,"note"=>"施肥","cost"=>4786),
                array("date"=>"2026-04-11","paid"=>0,"fert"=>0,"pest"=>810,"lab"=>400,"note"=>"打药","cost"=>1210),
                array("date"=>"2026-04-12","paid"=>0,"fert"=>3910,"pest"=>0,"lab"=>0,"note"=>"","cost"=>3910)
            ),
            "totalCost" => 110114,
            "totalPrice" => 148888,
            "paid" => 98888
        ),
        "甘传雄园" => array(
            "list" => array(
                array("date"=>"2026-04-02","paid"=>85000,"fert"=>0,"pest"=>0,"lab"=>0,"note"=>"","cost"=>85000),
                array("date"=>"2026-04-06","paid"=>0,"fert"=>3770,"pest"=>780,"lab"=>400,"note"=>"打药","cost"=>4950),
                array("date"=>"2026-04-09","paid"=>0,"fert"=>0,"pest"=>0,"lab"=>2000,"note"=>"施肥","cost"=>2000),
                array("date"=>"2026-04-10","paid"=>0,"fert"=>0,"pest"=>0,"lab"=>320,"note"=>"浇水","cost"=>320),
                array("date"=>"2026-04-11","paid"=>0,"fert"=>0,"pest"=>790,"lab"=>0,"note"=>"","cost"=>790),
                array("date"=>"2026-04-12","paid"=>0,"fert"=>0,"pest"=>0,"lab"=>400,"note"=>"打药","cost"=>400)
            ),
            "totalCost" => 93460,
            "totalPrice" => 135000,
            "paid" => 85000
        ),
        "么三园" => array(
            "list" => array(
                array("date"=>"2026-04-10","paid"=>108000,"fert"=>0,"pest"=>0,"lab"=>0,"note"=>"","cost"=>108000),
                array("date"=>"2026-04-11","paid"=>0,"fert"=>0,"pest"=>1060,"lab"=>0,"note"=>"","cost"=>1060),
                array("date"=>"2026-04-12","paid"=>0,"fert"=>3190,"pest"=>0,"lab"=>0,"note"=>"","cost"=>3190)
            ),
            "totalCost" => 112250,
            "totalPrice" => 168000,
            "paid" => 108000
        ),
        "谢琼儿园" => array(
            "list" => array(
                array("date"=>"2026-04-10","paid"=>30000,"fert"=>0,"pest"=>0,"lab"=>0,"note"=>"","cost"=>30000),
                array("date"=>"2026-04-11","paid"=>0,"fert"=>0,"pest"=>330,"lab"=>150,"note"=>"打药","cost"=>480)
            ),
            "totalCost" => 30480,
            "totalPrice" => 42000,
            "paid" => 30000
        )
    ),
    "totalAllCost" => 346304
);

if (!file_exists($data_file)) {
    file_put_contents($data_file, json_encode($init_data, JSON_UNESCAPED_UNICODE));
}
$data = json_decode(file_get_contents($data_file), true);

foreach ($data['gardens'] as $g_name => &$g) {
    $g['totalCost'] = isset($g['totalCost']) ? $g['totalCost'] : 0;
    $g['totalPrice'] = isset($g['totalPrice']) ? $g['totalPrice'] : 0;
    $g['paid'] = isset($g['paid']) ? $g['paid'] : 0;

    $calc_paid = 0;
    foreach ($g['list'] as &$item) {
        $item['paid'] = isset($item['paid']) ? intval($item['paid']) : 0;
        $item['fert'] = isset($item['fert']) ? intval($item['fert']) : 0;
        $item['pest'] = isset($item['pest']) ? intval($item['pest']) : 0;
        $item['lab'] = isset($item['lab']) ? intval($item['lab']) : 0;
        $item['note'] = isset($item['note']) ? trim($item['note']) : '';
        $item['cost'] = $item['paid'] + $item['fert'] + $item['pest'] + $item['lab'];
        $calc_paid += $item['paid'];
    }
    $g['paid'] = $calc_paid;
}
unset($g, $item);
$data['totalAllCost'] = isset($data['totalAllCost']) ? intval($data['totalAllCost']) : 0;

if (isset($_POST['add_garden']) && !empty($_POST['add_garden'])) {
    $name = trim($_POST['add_garden']);
    $totalPrice = intval($_POST['totalPrice']);

    if (!isset($data['gardens'][$name])) {
        $data['gardens'][$name] = array(
            'list' => array(),
            'totalCost' => 0,
            'totalPrice' => $totalPrice,
            'paid' => 0
        );
        file_put_contents($data_file, json_encode($data, JSON_UNESCAPED_UNICODE));
    }
    header("Location: ./");
    exit;
}

if (isset($_POST['garden']) && !empty($_POST['garden'])) {
    $g = $_POST['garden'];
    $date = $_POST['date'];

    $paid = isset($_POST['paid']) && $_POST['paid'] !== '' ? intval($_POST['paid']) : 0;
    $fert = isset($_POST['fert']) && $_POST['fert'] !== '' ? intval($_POST['fert']) : 0;
    $pest = isset($_POST['pest']) && $_POST['pest'] !== '' ? intval($_POST['pest']) : 0;
    $lab  = isset($_POST['lab'])  && $_POST['lab']  !== '' ? intval($_POST['lab'])  : 0;
    $note = isset($_POST['note']) ? trim($_POST['note']) : '';

    $cost = $paid + $fert + $pest + $lab;

    $data['gardens'][$g]['list'][] = array(
        'date' => $date,
        'paid' => $paid,
        'fert' => $fert,
        'pest' => $pest,
        'lab'  => $lab,
        'note' => $note,
        'cost' => $cost
    );

    $data['gardens'][$g]['totalCost'] += $cost;
    $data['totalAllCost'] += $cost;
    $data['gardens'][$g]['paid'] += $paid;

    file_put_contents($data_file, json_encode($data, JSON_UNESCAPED_UNICODE));
    header("Location: ./");
    exit;
}

if (isset($_POST['del_item']) && isset($_POST['garden_name'])) {
    $g = $_POST['garden_name'];
    $i = intval($_POST['del_item']);

    if (isset($data['gardens'][$g]['list'][$i])) {
        $item = $data['gardens'][$g]['list'][$i];
        $data['gardens'][$g]['totalCost'] -= $item['cost'];
        $data['totalAllCost'] -= $item['cost'];
        $data['gardens'][$g]['paid'] -= $item['paid'];
        array_splice($data['gardens'][$g]['list'], $i, 1);

        file_put_contents($data_file, json_encode($data, JSON_UNESCAPED_UNICODE));
    }
    header("Location: ./");
    exit;
}

if (isset($_POST['del_garden'])) {
    $g = $_POST['del_garden'];
    if (isset($data['gardens'][$g])) {
        $data['totalAllCost'] -= $data['gardens'][$g]['totalCost'];
        unset($data['gardens'][$g]);
        file_put_contents($data_file, json_encode($data, JSON_UNESCAPED_UNICODE));
    }
    header("Location: ./");
    exit;
}

function sumPaid($list) { $s=0; foreach($list as $r)$s+=$r['paid']; return $s; }
function sumFert($list) { $s=0; foreach($list as $r)$s+=$r['fert']; return $s; }
function sumPest($list) { $s=0; foreach($list as $r)$s+=$r['pest']; return $s; }
function sumLab($list)  { $s=0; foreach($list as $r)$s+=$r['lab'];  return $s; }
function sumCost($list) { $s=0; foreach($list as $r)$s+=$r['cost']; return $s; }
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>荔枝园记账</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:system-ui}
body{background:#f4f6f8;padding:10px;max-width:600px;margin:0 auto}
.card{background:#fff;border-radius:14px;padding:16px;margin-bottom:12px}
.title{font-size:18px;font-weight:bold;margin-bottom:10px}
.garden-bar{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px}
.garden-bar button{padding:10px 12px;border-radius:10px;border:none;background:#07c160;color:white}
.add-box{display:flex;gap:8px;margin-bottom:10px;flex-wrap:wrap}
.add-box input{flex:1;min-width:100px;padding:10px;border:1px solid #ddd;border-radius:8px}
.input-line{display:flex;gap:8px;margin-bottom:8px;flex-wrap:wrap}
.input-line input{flex:1;min-width:100px;padding:10px;border:1px solid #ddd;border-radius:8px}
.btn{width:100%;background:#07c160;color:white;border:none;border-radius:10px;padding:12px;margin-top:8px}
.del-btn{background:#ff4444;color:white;border:none;padding:4px 8px;border-radius:6px;font-size:12px}
.garden-box{margin-bottom:20px}
.garden-title{display:flex;justify-content:space-between;align-items:center;font-weight:bold;margin-bottom:6px}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #ddd;padding:6px;text-align:center;font-size:13px}
.sum-row{background:#e6f7ff;font-weight:bold}
.all-total{font-size:16px;font-weight:bold;color:#d32f2f;text-align:center;padding:12px;background:#ffebee;border-radius:10px;margin-top:10px}
</style>
</head>
<body>

<div class="card">
  <div class="title">荔枝园记账</div>
  <input type="date" form="saveForm" value="<?php echo date('Y-m-d')?>" style="width:100%;margin-bottom:10px">

  <form method="post" class="add-box">
    <input name="add_garden" placeholder="果园名称" required>
    <input name="totalPrice" type="number" placeholder="果园总价" required>
    <button type="submit">新增果园</button>
  </form>

  <div class="garden-bar">
    <?php foreach($data['gardens'] as $name=>$v): ?>
    <button onclick="selectGarden('<?php echo $name?>')"><?php echo $name?></button>
    <?php endforeach; ?>
  </div>

  <form id="saveForm" method="post">
    <input type="hidden" name="garden" id="garden">
    <input type="hidden" name="date" value="<?php echo date('Y-m-d')?>">

    <div class="input-line">
      <input type="number" name="paid" placeholder="采购已付款">
      <input type="number" name="fert" placeholder="肥料">
      <input type="number" name="pest" placeholder="农药">
    </div>
    <div class="input-line">
      <input type="number" name="lab" placeholder="工钱">
      <input name="note" placeholder="备注">
    </div>
    <button class="btn" type="submit">保存</button>
  </form>
</div>

<?php foreach($data['gardens'] as $name=>$g): ?>
<div class="garden-box">
  <div class="garden-title">
    <?php echo $name?>
    <form method="post" onsubmit="return confirm('确定删园？')" style="display:inline">
      <button type="submit" name="del_garden" value="<?php echo $name?>">删园</button>
    </form>
  </div>
  <table>
    <tr>
      <th>日期</th>
      <th>采购已付</th>
      <th>肥料</th>
      <th>农药</th>
      <th>工钱</th>
      <th>备注</th>
      <th>小计</th>
      <th>操作</th>
    </tr>
    <?php if(empty($g['list'])): ?>
    <tr><td colspan="8" style="color:#999">暂无记录</td></tr>
    <?php else: ?>
    <?php foreach($g['list'] as $i=>$row): ?>
    <tr>
      <td><?php echo $row['date']?></td>
      <td><?php echo $row['paid']?></td>
      <td><?php echo $row['fert']?></td>
      <td><?php echo $row['pest']?></td>
      <td><?php echo $row['lab']?></td>
      <td style="font-size:12px"><?php echo $row['note']?></td>
      <td><?php echo $row['cost']?></td>
      <td>
        <form method="post" onsubmit="return confirm('删除这条？')" style="display:inline">
          <input type="hidden" name="garden_name" value="<?php echo $name?>">
          <button class="del-btn" name="del_item" value="<?php echo $i?>">删</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php endif; ?>
    <tr class="sum-row">
      <td>合计</td>
      <td><?php echo sumPaid($g['list'])?></td>
      <td><?php echo sumFert($g['list'])?></td>
      <td><?php echo sumPest($g['list'])?></td>
      <td><?php echo sumLab($g['list'])?></td>
      <td></td>
      <td><?php echo sumCost($g['list'])?></td>
      <td style="font-size:12px">
        总价：<?php echo $g['totalPrice']?><br>
        已付：<?php echo $g['paid']?><br>
        剩余：<?php echo $g['totalPrice'] - $g['paid']?>
      </td>
    </tr>
  </table>
</div>
<?php endforeach; ?>

<div class="card">
  <div class="all-total">全园总支出：<?php echo $data['totalAllCost']?> 元</div>
</div>

<script>
function selectGarden(name){
  document.getElementById('garden').value=name;
  document.querySelectorAll('.garden-bar button').forEach(b=>{
    b.style.background = b.innerText==name ? '#039657' : '#07c160';
  })
}
</script>
</body>
</html>