<div class="row">
    <div class="col-md-12">
        <div class="box box-primary border0 mb0 margesection">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('cast') . " " . $this->lang->line('report') ?></h3>

            </div>
            <div class="">

                <!-- CSS Code: Place this code in the document's head (between the 'head' tags) -->
                <style>
                    table.GeneratedTable {
                        width: 100%;
                        background-color: #ffffff;
                        border-collapse: collapse;
                        border-width: 2px;
                        border-color: #1f1e19;
                        border-style: solid;
                        color: #000000;
                    }

                    table.GeneratedTable td,
                    table.GeneratedTable th {
                        border-width: 2px;
                        border-color: #1f1e19;
                        border-style: solid;
                        padding: 3px;
                    }

                    table.GeneratedTable thead {
                        background-color: #f6f5f4;
                    }
                </style>

                <!-- HTML Code: Place this code in the document's body (between the 'body' tags) where the table should appear -->
                <table class="GeneratedTable" id="areaToPrint" border="2">
                    <thead>
                        <tr>
                            <th rowspan="2" style="text-align:center">Sno.</th>
                            <th rowspan="2" style="text-align:center">Class</th>
                            <?php
                            foreach ($categorylist as $key => $cat) {
                            ?>
                                <th colspan="3" style="text-align:center"><?php echo $cat['category'] ?></th>
                            <?php
                            }
                            ?>
                        </tr>
                        <tr>
                            <?php
                            foreach ($categorylist as $key => $cat) {
                            ?>
                                <th style="text-align:center">Boys</th>
                                <th style="text-align:center">Girls</th>
                                <th style="text-align:center">Total</th>
                            <?php
                            }
                            ?>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $boys = [];
                        $girls = [];
                        $category = [];
                        foreach ($classes as $key => $cls) {
                        ?>
                            <tr>
                                <td style="text-align:center"><?php echo $key + 1; ?></td>
                                <td style="text-align:center"><?php echo $cls['class']; ?></td>
                                <?php
                                foreach ($categorylist as $key => $cat) {
                                ?>
                                    <td style="text-align:center"><?php echo $male = ($result[$cls['class']]['Male'][$cat['category']]) ?? "0" ?></td>
                                    <td style="text-align:center"><?php echo $female = ($result[$cls['class']]['Female'][$cat['category']]) ?? "0" ?></td>
                                    <td style="text-align:center"><?php echo $male + $female; ?></td>
                                <?php
                                    $boys[$cat['category']]['Male'] += $male;
                                    $girls[$cat['category']]['Female'] += $female;
                                    $category[$cat['category']] += $male + $female;
                                }
                                ?>

                            </tr>
                        <?php
                        }
                        ?>
                        <tr>
                            <td colspan="2" style="text-align:center;font-weight: bold;">Total</td>
                            <?php
                            foreach ($categorylist as $key => $cat) {
                            ?>
                                <td style="text-align:center"><?php echo $boys[$cat['category']]['Male'] ?></td>
                                <td style="text-align:center"><?php echo $girls[$cat['category']]['Female'] ?></td>
                                <td style="text-align:center"><?php echo $category[$cat['category']] ?></td>
                            <?php
                            }
                            ?>
                        </tr>
                    </tbody>
                </table>
            </div>
            <br>
            <div><button onClick="printDiv()">Print this page</button></div>
        </div>

    </div>
</div>
<script>
    function printDiv() {
        var divToPrint = document.getElementById('areaToPrint');
        newWin = window.open("");
        newWin.document.write(divToPrint.outerHTML);
        newWin.print();
        newWin.close();
    }
</script>