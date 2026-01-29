foreach ($query as $item):
                        $finalizeResultCheck = $db->from('tAcademicStaffsRefereeResults')
                                                  ->where('asrrApplicationId',$item('uaId'))
                                                  ->where('asrrRefereeUserId',$_SESSION['uId'])
                                                  ->first();
                        ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $item['uaId'].' '.$item['uName'].' '.$item['uSurname'] ?></td>
                            <td><?= $item['asStaffTitle'] ?> </td>
                            <td><?= $item['ufiName'] ?></td>
                            <td><?= $item['udaName'] ?></td>
                            <td><?= $item['asRequirement'] ?></td>
                            <td> <a class="btn btn-custom btn-sm" href="<?= URL.'/basvuruDetay/'.str_replace('/','ATA57',encrypt($item['uaId'])) ?>"> <i class="fa fa-search"></i> Detay Görüntüle</a> </td>
                            <td> <button class="btn btn-custom btn-sm" onclick="getCriteriaCommissionerReports('<?= encrypt($item['uaId']) ?>')"> <i class="fa fa-search"></i> Raporları Görüntüle</button> </td>
                            <td>
                                <?php if($finalizeResultCheck): ?>
                                <span class="badge badge-<?= $finalizeResultCheck['asrrResult'] == 'Onaylandı' ? 'success' : 'danger' ?>" style="padding: 10px; font-size: 90%"><?= $finalizeResultCheck['asrrResult'] ?></span>
                                <?php else: ?>
                                <button onclick="finalizeApplication('<?= encrypt($item('uaId')) ?>','<?= encrypt('Onayla') ?>')" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Onayla"> <i class="fa fa-check"></i> </button>
                                <button onclick="finalizeApplication('<?= encrypt($item('uaId')) ?>','<?= encrypt('Reddet') ?>')" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Reddet"> <i class="fa fa-times"></i> </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php
                        $i++;
                    endforeach;